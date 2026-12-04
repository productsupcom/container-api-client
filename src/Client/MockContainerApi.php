<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use GuzzleHttp\Psr7\Utils;
use Monolog\Formatter\NormalizerFormatter;
use Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200Data;
use Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data;
use Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200DataItem;
use Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202;
use Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202Data;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\InvalidMockClassificationListResponse;
use Productsup\CDE\ContainerApi\Exception\InvalidMockProcessResponse;
use Productsup\CDE\ContainerApi\Exception\ProcessNotFoundException;
use Productsup\CDE\ContainerApi\Model\Process;
use Psr\Http\Message\StreamInterface;
use Ramsey\Uuid\Uuid;

class MockContainerApi implements ContainerApiInterface
{
    use SpecificReadTrait;
    use SpecificCountTrait;
    use SpecificWriteTrait;
    use SpecificLogTrait;

    private const SEPARATOR_DEFAULT = '_';

    private array $items = [
        self::FILE_INPUT => [],
        self::FILE_NEW => [],
        self::FILE_MODIFIED => [],
        self::FILE_UNCHANGED => [],
        self::FILE_DELETED => [],
        self::FILE_OUTPUT => [],
        self::FILE_FEEDBACK => [],
    ];

    private array $cursors = [
        self::FILE_INPUT => 0,
        self::FILE_NEW => 0,
        self::FILE_MODIFIED => 0,
        self::FILE_UNCHANGED => 0,
        self::FILE_DELETED => 0,
    ];

    private array $feedbackHeaders = [];

    /** @var bool[] */
    private array $statuses = [];
    private NormalizerFormatter $formatter;
    /** @var string[]|Process[]|\Exception[] */
    private array $storeToInternalStorageResponses = [];
    private array $logs = [];
    private array $notifications = [];
    private array $report = [];
    /** @var Process[][]|\Exception[] */
    private array $pendingProcessesToInternalStorageResponses = [];
    private array $classificationListResponses = [];

    public function __construct()
    {
        $this->formatter = new NormalizerFormatter();
    }

    public function getOutputWrittenContent(): array
    {
        return $this->combineItems($this->items[self::FILE_OUTPUT]);
    }

    public function getFeedbackWrittenContent(): array
    {
        return $this->combineItems($this->items[self::FILE_FEEDBACK]);
    }

    private function combineItems($items): array
    {
        foreach ($items as $item) {
            $this->feedbackHeaders = array_values(array_unique(array_merge($this->feedbackHeaders, array_keys($item))));
        }

        $data = [];
        foreach ($items as $item) {
            $finalItem = [];
            foreach ($this->feedbackHeaders as $header) {
                $finalItem[$header] = isset($item[$header]) ? $item[$header] : null;
            }
            $data[] = $finalItem;
        }

        return $data;
    }

    public function appendItemsInFile(string $fileType, array|\Throwable ...$items): void
    {
        foreach ($items as $item) {
            $this->items[$fileType][] = $item;
        }
    }

    public function appendLiveStatus(bool ...$statuses): void
    {
        foreach ($statuses as $status) {
            $this->statuses[] = $status;
        }
    }

    /**
     * @throws FileNotFoundException
     * @throws ApiFailureException
     */
    public function yieldFromFile(string $file, array $queryParameters = []): \Traversable
    {
        $this->restartInputFileCursor($file);

        while ($response = $this->nextFromFile($file, $queryParameters)) {
            if (!is_array($response->getData())) {
                throw new ApiFailureException('No data');
            }

            yield $response->getData();
        }
    }

    public function nextFromFile(string $file, array $queryParameters = []): ?InputTypeNextGetResponse200
    {
        $item = $this->items[$file][$this->cursors[$file]] ?? null;

        $this->cursors[$file]++;

        if ($item instanceof \Throwable) {
            throw $item;
        }

        if ($item === null) {
            return null;
        }

        return (new InputTypeNextGetResponse200())->setData($item);
    }

    /**
     * @throws ApiFailureException
     * @throws FileNotFoundException
     */
    public function yieldBatchFromFile(string $file, array $queryParameters = []): \Traversable
    {
        $this->restartInputFileCursor($file);

        while ($response = $this->nextBatchFromFile($file, $queryParameters)) {
            if (!is_array($response->getData())) {
                throw new ApiFailureException('No data');
            }

            yield $response->getData();
        }
    }

    public function streamFrom(string $file, array $queryParameters = []): \Generator
    {
        $this->restartInputFileCursor($file);

        while ($response = $this->nextBatchFromFile($file, $queryParameters)) {
            if (!is_array($response->getData())) {
                throw new ApiFailureException('No data');
            }

            yield $response->getData();
        }
    }

    public function nextBatchFromFile(string $file, array $queryParameters = []): ?InputTypeNextBatchGetResponse200
    {
        $batchSize = $queryParameters['size'];

        if ($batchSize <= 0) {
            return null;
        }

        $data = [];
        for ($i = 0; $i < $batchSize; $i++) {
            $item = $this->nextFromFile($file, $queryParameters);
            if ($item === null) {
                break;
            }

            if (!is_array($item->getData())) {
                break;
            }

            $data[] = $item->getData();
        }

        if (empty($data)) {
            return null;
        }

        return (new InputTypeNextBatchGetResponse200())->setData($data);
    }

    public function restartInputFileCursor(string $file): void
    {
        $this->cursors[$file] = 0;
    }

    public function appendToFile(string $file, array $item, ?string $separator = null): void
    {
        $this->appendManyToFile($file, [$item], $separator);
    }

    public function appendManyToFile(string $file, array $items, ?string $separator = null): void
    {
        foreach ($items as $item) {
            $this->items[$file][] = $this->doFlatten($item, $separator ?? self::SEPARATOR_DEFAULT);
        }
    }

    public function streamTo(string $file, \Generator $itemsGenerator): void
    {
        foreach ($itemsGenerator as $item) {
            $this->items[$file][] = $this->doFlatten($item, self::SEPARATOR_DEFAULT);
        }
    }

    public function isLive(): bool
    {
        if (empty($this->statuses)) {
            return true;
        }

        return array_shift($this->statuses);
    }

    public function appendProcessToInternalStorageResponse(string|Process|\Exception ...$responses): void
    {
        foreach ($responses as $response) {
            $this->storeToInternalStorageResponses[] = $response;
        }
    }

    public function storeToInternalStorage(string $localPath, string $remotePath): string
    {
        if (empty($this->storeToInternalStorageResponses)) {
            return (Uuid::uuid4())->toString();
        }

        $response = array_shift($this->storeToInternalStorageResponses);

        if ($response instanceof \Exception) {
            throw $response;
        }

        if ($response instanceof Process) {
            return $response->getId();
        }

        if (is_string($response)) {
            return $response;
        }

        throw new InvalidMockProcessResponse();
    }

    public function log(string $level, string $message, array $context = []): void
    {
        if ($level === ContainerApiInterface::LOG_LEVEL_REPORT) {
            $this->report = array_merge(['Message' => $message], $context);

            return;
        }

        $this->logs[] = [
            'message' => sprintf('%s: %s', strtoupper($level), $message),
            'context' => $this->formatter->format($context),
        ];
    }

    public function sendLog(string $level, string $message, array $context = []): void
    {
        $this->logs[] = [
            'message' => \sprintf('%s: %s', \strtoupper($level), $message),
            'context' => $this->formatter->format($context),
        ];
    }

    public function sendNotification(string $level, string $message, array $context = []): void
    {
        $this->notifications[] = [
            'message' => \sprintf('%s: %s', \strtoupper($level), $message),
            'context' => $this->formatter->format($context),
        ];
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function getNotifications(): array
    {
        return $this->notifications;
    }

    public function getReport(): array
    {
        return $this->report;
    }

    public function getLogStrings(): array
    {
        return array_map(static fn (array $item) => $item['message'] ?? '', $this->logs);
    }

    public function getNotificationStrings(): array
    {
        return \array_map(static fn (array $item) => $item['message'] ?? '', $this->notifications);
    }

    public function getLogsAggregated(): string
    {
        return implode(PHP_EOL, $this->getLogStrings());
    }

    public function getNotificationsAggregated(): string
    {
        return \implode(PHP_EOL, $this->getNotificationStrings());
    }

    public function showProcess(string $uuid): Process
    {
        if (empty($this->storeToInternalStorageResponses)) {
            throw ProcessNotFoundException::withUuid($uuid);
        }

        $response = array_shift($this->storeToInternalStorageResponses);

        if ($response instanceof \Exception) {
            throw $response;
        }

        if ($response instanceof Process) {
            return $response;
        }

        throw new InvalidMockProcessResponse();
    }

    /** @param Process[]|\Exception ...$responses */
    public function appendPendingProcessesToInternalStorageResponse(array|\Exception ...$responses): void
    {
        foreach ($responses as $response) {
            $this->pendingProcessesToInternalStorageResponses[] = $response;
        }
    }

    public function listPendingProcesses(): array
    {
        if (empty($this->pendingProcessesToInternalStorageResponses)) {
            return [];
        }

        $response = array_shift($this->pendingProcessesToInternalStorageResponses);

        if ($response instanceof \Exception) {
            throw $response;
        }

        if (!is_array($response)) {
            throw new InvalidMockProcessResponse();
        }

        foreach ($response as $item) {
            if (!$item instanceof Process) {
                throw new InvalidMockProcessResponse();
            }
        }

        return $response;
    }

    public function countItemsFromFile(string $file): int
    {
        $response = (new ItemsTypeCountGetResponse200())
            ->setMessage('Items counted successfully.')
            ->setData(
                (new ItemsTypeCountGetResponse200Data())->setCount(0)
            );

        return $response->getData()->getCount();
    }

    public function showColumnsOrder(): ?array
    {
        $response = (new ExportsColumnsOrderGetResponse200())
            ->setMessage('Successfully retrieved column order.')
            ->setData(
                (new ExportsColumnsOrderGetResponse200Data())->setOrder(['id', 'name', 'title'])
            );

        return $response->getData()->getOrder();
    }

    public function saveAsyncFeedbackConfig(array $connectorConfig, array $serviceConfig = []): string
    {
        return 'Async feedback config saved successfully.';
    }

    private function doFlatten(array $nestedArray, string $separator, string $keyRoot = ''): array
    {
        $result = [];

        foreach ($nestedArray as $key => $value) {
            if (\is_array($value)) {
                $result += $this->doFlatten($value, $separator, "{$keyRoot}{$key}{$separator}");
            } else {
                $result[$keyRoot . $key] = (string)$value;
            }
        }

        return $result;
    }

    public function listClassifications(array $queryParameters = []): array
    {
        if (empty($this->classificationListResponses)) {
            return [];
        }

        $response = array_shift($this->classificationListResponses);

        if ($response instanceof \Exception) {
            throw $response;
        }

        if (!is_array($response)) {
            throw new InvalidMockClassificationListResponse();
        }

        foreach ($response as $item) {
            if (!$item instanceof Process) {
                throw new InvalidMockClassificationListResponse();
            }
        }

        return $response;
    }

    public function uploadObjectFromExchangeFolderToBucket(string $pathToLocalFile, string $remoteBucketKey): string
    {
        return '';
    }

    public function uploadToTransport(
        string  $pathToLocalFile,
        string  $remoteFilePath,
        ?string $contentType = null,
        ?int    $expiryDays = null,
        bool    $skipIfUnchanged = false,
    ): UploadToTransportPostResponse202 {
        return (new UploadToTransportPostResponse202())
            ->setMessage('successful operation.')
            ->setData(
                (new UploadToTransportPostResponse202Data())
                    ->setKey($remoteFilePath)
                    ->setPath($remoteFilePath)
                    ->setUnchanged(false)
            );
    }

    public function listOnTransport(array $queryParameters = []): array
    {
        return [];
    }

    public function downloadObjectFromBucketToExchangeFolder(string $remoteBucketKey): string
    {
        return '';
    }

    public function deleteObjectFromBucket(string $remoteBucketKey): void
    {

    }

    public function showHeaders(string $file): array
    {
        $response = (new ItemsTypeHeadersGetResponse200())->setData(['id', 'name', '___column']);

        return $response->getData();
    }

    public function showRunStorageUnspecified(): array
    {
        $file1 = new RunStorageUnspecifiedGetResponse200DataItem();
        $file1->setType('unspecified');
        $file1->setName('file-unspecified-1.ext');

        $file2 = new RunStorageUnspecifiedGetResponse200DataItem();
        $file2->setType('unspecified');
        $file2->setName('file-unspecified-2.ext');

        $response = (new RunStorageUnspecifiedGetResponse200())->setData([$file1, $file2]);

        return $response->getData();
    }

    public function streamDataToInternalStorageKey(string $data, string $key): void
    {
    }

    public function streamToInternalStorageKey(StreamInterface $stream, string $key): void
    {
    }

    public function streamFromInternalStorageKey(string $key): StreamInterface
    {
        return Utils::streamFor(
            'This is a test stream data.',
        );
    }

    public function streamDataToExchangeStorageKey(string $data, string $key): void
    {
    }

    public function streamToExchangeStorageKey(StreamInterface $stream, string $key): void
    {
    }

    public function streamFromExchangeStorageKey(string $key): StreamInterface
    {
        return Utils::streamFor(
            'This is a test stream data.',
        );
    }

    public function appendToOutputFileRawPayload(string $file, string $jsonPayload): void
    {
        $payload = json_decode($jsonPayload, true);

        $this->appendManyToFile($file, $payload['data']);
    }

    public function saveEventLogRawPayload(string $jsonPayload): void
    {
    }

    public function readInputStreamItems(): StreamInterface
    {
        return Utils::streamFor('');
    }

    public function writeCreateItemsToOutputStream(StreamInterface $payload): void
    {
    }

    public function writeUpdateItemsToOutputStream(StreamInterface $payload): void
    {
    }

    public function writeReplaceItemsToOutputStream(StreamInterface $payload): void
    {
    }

    public function writeDeleteItemsToOutputStream(StreamInterface $payload): void
    {
    }

    public function deleteAllFromOutputStream(): void
    {
    }

    public function readInputStreamOffsets(): string
    {
        return '';
    }

    public function commitInputStreamOffsets(string $jsonPayload): void
    {
    }

    /**
     * @return array{input_stream_id?: string, output_stream_id?: string}
     */
    public function readStreamContext(): array
    {
        return [
            'input_stream_id'  => '',
            'output_stream_id' => '',
        ];
    }
}
