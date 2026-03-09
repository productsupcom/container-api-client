<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use GuzzleHttp\Psr7\Utils;
use MessagePack\MessagePack;
use Monolog\Formatter\FormatterInterface;
use Monolog\Formatter\NormalizerFormatter;
use Productsup\CDE\ContainerApi\BaseClient\Client;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddLogBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddNotificationBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketDeleteFileBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeDownloadBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeUploadBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchInternalServerErrorException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextInternalServerErrorException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\SaveAsyncFeedbackConfigBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\SaveEventLogsBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ShowProcessNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToInternalStorageBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\UploadToTransportBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\WriteToOutputFileBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202;
use Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202;
use Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200DataItem;
use Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data;
use Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200DataItem;
use Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200Data;
use Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202;
use Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput;
use Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202;
use Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput;
use Productsup\CDE\ContainerApi\EndpointOverride\RunStorageStreamUnspecifiedFileWithGuzzleStream;
use Productsup\CDE\ContainerApi\EndpointOverride\SaveEventLogsRawPayload;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamFromBucketWithGuzzleStream;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamFrom;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamTo;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamToOutputFile;
use Productsup\CDE\ContainerApi\EndpointOverride\WriteToOutputFileRawPayload;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\Exception\DeleteObjectFromBucketFailed;
use Productsup\CDE\ContainerApi\Exception\DownloadObjectFromBucketToExchangeFolderFailed;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\LogFailed;
use Productsup\CDE\ContainerApi\Exception\NotificationFailed;
use Productsup\CDE\ContainerApi\Exception\ProcessNotFoundException;
use Productsup\CDE\ContainerApi\Exception\SaveAsyncFeedbackConfigFailed;
use Productsup\CDE\ContainerApi\Exception\StoreFileFailed;
use Productsup\CDE\ContainerApi\Exception\UploadObjectFromExchangeFolderToBucketFailed;
use Productsup\CDE\ContainerApi\Exception\UploadToTransportFailed;
use Productsup\CDE\ContainerApi\Model\Classification;
use Productsup\CDE\ContainerApi\Model\Process;
use Productsup\CDE\ContainerApi\Stream\MessagePackDataCodec;
use Psr\Http\Message\StreamInterface;

class ContainerApi implements ContainerApiInterface
{
    use SpecificReadTrait;
    use SpecificCountTrait;
    use SpecificWriteTrait;
    use SpecificLogTrait;

    private const APPEND_TO_ATTRIBUTES_LIMIT_PER_CHUNK = 200000;
    private const STREAM_TO_ATTRIBUTES_LIMIT_PER_CHUNK = 200000;

    public function __construct(
        private Client                    $client,
        private ?FormatterInterface       $formatter = null,
        private ArrayObjectToArrayAdapter $adapter = new ArrayObjectToArrayAdapter(),
    ) {
        if (!$this->formatter instanceof FormatterInterface) {
            $this->formatter = new NormalizerFormatter();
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
            if ($response->getData() === null) {
                throw new ApiFailureException('No data');
            }

            yield $response->getData();
        }
    }

    public function nextFromFile(string $file, array $queryParameters = []): ?InputTypeNextGetResponse200
    {
        try {
            $response = $this->client->readInputFileNext($file, $queryParameters);
            if ($response === null) {
                return null;
            }
            $response->setData($this->adapter->toArray($response->getData()));
            return $response;
        } catch (ReadInputFileNextNotFoundException) {
            throw new FileNotFoundException();
        } catch (ReadInputFileNextInternalServerErrorException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    /**
     * @throws ApiFailureException
     * @throws FileNotFoundException
     */
    public function yieldBatchFromFile(string $file, array $queryParameters = []): \Traversable
    {
        $this->restartInputFileCursor($file);

        while ($response = $this->nextBatchFromFile($file, $queryParameters)) {
            $data = $response->getData();

            if (empty($data)) {
                return;
            }

            yield $data;
        }
    }

    public function streamFrom(string $file, array $queryParameters = []): \Generator
    {
        $this->restartInputFileCursor($file);

        while (true) {
            try {
                $nextGenerator = $this->client->executeEndpoint(new StreamFrom($file, $queryParameters));

                if (empty($nextGenerator)) {
                    break;
                }

                yield from $nextGenerator;
            } catch (ReadInputFileNextBatchNotFoundException) {
                throw new FileNotFoundException();
            } catch (\Throwable $e) {
                throw ApiFailureException::withPrevious($e);
            }
        }
    }

    public function nextBatchFromFile(string $file, array $queryParameters = []): ?InputTypeNextBatchGetResponse200
    {
        try {
            $response = $this->client->readInputFileNextBatch($file, $queryParameters);
            $response->setData($this->adapter->toArray($response->getData()));
            return $response;
        } catch (ReadInputFileNextBatchNotFoundException) {
            throw new FileNotFoundException();
        } catch (ReadInputFileNextBatchBadRequestException|ReadInputFileNextBatchInternalServerErrorException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    public function restartInputFileCursor(string $file): void
    {
        try {
            $this->client->restartCursorInputFile($file);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    public function appendToFile(string $file, array $item, ?string $separator = null): void
    {
        $this->appendChunkTo($file, [$item], $separator);
    }

    public function appendManyToFile(string $file, array $items, ?string $separator = null): void
    {
        $chunkToWrite = [];
        $attributesCount = 0;
        $attributesPerItem = null;

        foreach ($items as $item) {
            if ($attributesPerItem === null) {
                $attributesPerItem = \count($item);
            }

            if ($attributesCount + $attributesPerItem > self::APPEND_TO_ATTRIBUTES_LIMIT_PER_CHUNK) {
                $this->appendChunkTo($file, $chunkToWrite, $separator);
                $chunkToWrite = [];
                $attributesCount = 0;
            }

            $chunkToWrite[] = $item;
            $attributesCount += $attributesPerItem;
        }

        if ($chunkToWrite !== []) {
            $this->appendChunkTo($file, $chunkToWrite, $separator);
        }
    }

    public function streamTo(string $file, \Generator $itemsGenerator): void
    {
        while ($itemsGenerator->valid()) {
            $chunkSubGenerator = (function () use ($itemsGenerator) {
                $attributesCount = 0;
                $attributesPerItem = null;

                while ($itemsGenerator->valid()  && $attributesCount < self::STREAM_TO_ATTRIBUTES_LIMIT_PER_CHUNK) {
                    $item = $itemsGenerator->current();

                    if ($attributesPerItem === null) {
                        $attributesPerItem = \count($item);
                    }

                    $attributesCount += $attributesPerItem;

                    yield $item;
                    $itemsGenerator->next();
                }
            })();

            $this->streamChunkTo($file, $chunkSubGenerator);
        }
    }

    /**
     * This method will send a prepared json payload to container api. Payload has `meta` key with separator, and `data`
     * key with items. If json does not represent valid payload this route will append nothing, since the missing keys are
     * ignored, it will not raise exception if `data` is missing for example.
     */
    public function appendToOutputFileRawPayload(string $file, string $jsonPayload): void
    {
        $endpoint = new WriteToOutputFileRawPayload($file, $jsonPayload);

        try {
            $this->client->executeRawEndpoint($endpoint);
        } catch (WriteToOutputFileBadRequestException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    public function isLive(): bool
    {
        try {
            $this->client->ping();
            return true;
        } catch (UnexpectedStatusCodeException $e) {
            return false;
        }
    }

    public function storeToInternalStorage(string $localPath, string $remotePath): string
    {
        $body = (new StoreToInternalStorageInput())
            ->setSourceFile($localPath)
            ->setRemoteFile($remotePath);
        try {
            $response = $this->client->storeToInternalStorage($body);
        } catch (StoreToInternalStorageBadRequestException|UnexpectedStatusCodeException $e) {
            throw StoreFileFailed::withPrevious($e);
        }

        if (!$response instanceof StorageInternalPostResponse202) {
            throw new StoreFileFailed();
        }

        $id = $response->getData()?->getId();

        if (!is_string($id)) {
            throw new StoreFileFailed();
        }

        return $id;
    }

    public function log(string $level, string $message, array $context = []): void
    {
        $body = (new WriteLogInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->writeLog($level, $body);
        } catch (WriteLogBadRequestException|UnexpectedStatusCodeException $e) {
            throw LogFailed::withPrevious($e);
        }
    }

    public function sendLog(string $level, string $message, array $context = []): void
    {
        $body = (new AddLogInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->addLog($level, $body);
        } catch (AddLogBadRequestException|UnexpectedStatusCodeException $e) {
            throw LogFailed::withPrevious($e);
        }
    }

    public function sendNotification(string $level, string $message, array $context = []): void
    {
        $body = (new AddNotificationInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->addNotification($level, $body);
        } catch (AddNotificationBadRequestException|UnexpectedStatusCodeException $e) {
            throw NotificationFailed::withPrevious($e);
        }
    }

    public function saveEventLogRawPayload(string $jsonPayload): void
    {
        $endpoint = new SaveEventLogsRawPayload($jsonPayload);

        try {
            $this->client->executeRawEndpoint($endpoint);
        } catch (SaveEventLogsBadRequestException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    public function showProcess(string $uuid): Process
    {
        try {
            $process = $this->client->showProcess($uuid);
        } catch (ShowProcessNotFoundException) {
            throw ProcessNotFoundException::withUuid($uuid);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        if (!$process instanceof ProcessesUuidGetResponse200) {
            throw new ApiFailureException();
        }
        $data = $process->getData();
        if (!$data instanceof ProcessesUuidGetResponse200Data) {
            throw new ApiFailureException();
        }

        return $this->transformApiProcessToModelProcess($data);
    }

    public function listPendingProcesses(): array
    {
        try {
            $apiProcesses = $this->client->showPendingProcesses();
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        if (!$apiProcesses instanceof ProcessesPendingGetResponse200) {
            throw new ApiFailureException();
        }

        return array_map(
            fn (ProcessesPendingGetResponse200DataItem $apiProcess) => $this->transformApiProcessToModelProcess($apiProcess),
            $apiProcesses->getData() ?? []
        );
    }

    /**
     * @throws ApiFailureException
     */
    public function countItemsFromFile(string $file): int
    {
        try {
            /** @var ItemsTypeCountGetResponse200 $response */
            $response = $this->client->itemsCountInputFile($file);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        if ($response->getData() instanceof ItemsTypeCountGetResponse200Data) {
            return $response->getData()->getCount();
        }

        return 0;
    }

    /**
     * @throws ApiFailureException
     */
    public function showColumnsOrder(): ?array
    {
        try {
            $response = $this->client->showColumnOrder();
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        if ($response instanceof ExportsColumnsOrderGetResponse200) {
            return $response->getData()->getOrder();
        }

        return null;
    }

    public function listClassifications(array $queryParameters = []): array
    {
        try {
            $classifications = $this->client->csaClassificationsList($queryParameters);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        if (!$classifications instanceof CsaClassificationsGetResponse200) {
            throw new ApiFailureException();
        }

        return array_map(
            fn (CsaClassificationsGetResponse200DataItem $classification) => $this->transformApiClassificationToClassificationModel($classification),
            $classifications->getData() ?? []
        );
    }

    public function uploadObjectFromExchangeFolderToBucket(string $pathToLocalFile, string $remoteBucketKey): string
    {
        $body = (new BucketExchangeUploadInput())->setSourceFile($pathToLocalFile);
        try {
            $response = $this->client->bucketExchangeUpload($remoteBucketKey, $body);
        } catch (BucketExchangeUploadBadRequestException|UnexpectedStatusCodeException $e) {
            throw UploadObjectFromExchangeFolderToBucketFailed::withPrevious($e);
        }

        if (!$response instanceof BucketsExchangeUploadRemoteFilePutResponse202) {
            throw new UploadObjectFromExchangeFolderToBucketFailed();
        }

        return $response->getMessage();
    }

    public function uploadToTransport(string $pathToLocalFile, string $remoteFilePath): string
    {
        $body = (new UploadToTransportInput())
            ->setSourceFile($pathToLocalFile)
            ->setRemoteFile($remoteFilePath);

        try {
            $response = $this->client->uploadToTransport($body);
        } catch (UploadToTransportBadRequestException|UnexpectedStatusCodeException $e) {
            throw UploadToTransportFailed::withPrevious($e);
        }

        if (!$response instanceof UploadToTransportPostResponse202) {
            throw new UploadToTransportFailed();
        }

        return $response->getMessage();
    }

    public function downloadObjectFromBucketToExchangeFolder(string $remoteBucketKey): string
    {
        try {
            $response = $this->client->bucketExchangeDownload($remoteBucketKey);
        } catch (BucketExchangeDownloadBadRequestException|UnexpectedStatusCodeException $e) {
            throw DownloadObjectFromBucketToExchangeFolderFailed::withPrevious($e);
        }

        if (!$response instanceof BucketsExchangeDownloadRemoteFileGetResponse202) {
            throw new DownloadObjectFromBucketToExchangeFolderFailed();
        }

        return $response->getMessage();
    }

    public function deleteObjectFromBucket(string $remoteBucketKey): void
    {
        try {
            $this->client->bucketDeleteFile($remoteBucketKey);
        } catch (BucketDeleteFileBadRequestException|UnexpectedStatusCodeException $e) {
            throw DeleteObjectFromBucketFailed::withPrevious($e);
        }
    }

    /**
     * @throws ApiFailureException
     * @throws SaveAsyncFeedbackConfigFailed
     */
    public function saveAsyncFeedbackConfig(array $connectorConfig, array $serviceConfig = []): string
    {
        try {
            $asyncFeedbackConfig = new SaveAsyncFeedbackConfigInput();
            $asyncFeedbackConfig->setConnectorConfig($connectorConfig);
            $asyncFeedbackConfig->setServiceConfig($serviceConfig);

            $response = $this->client->saveAsyncFeedbackConfig($asyncFeedbackConfig);
        } catch (SaveAsyncFeedbackConfigBadRequestException $e) {
            throw SaveAsyncFeedbackConfigFailed::withPrevious($e);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        return $response->getMessage();
    }

    private function transformApiProcessToModelProcess(
        ProcessesUuidGetResponse200Data|ProcessesPendingGetResponse200DataItem $apiProcess
    ): Process {
        try {
            return new Process(
                $apiProcess->getId(),
                $apiProcess->getStatus(),
                $apiProcess->getExitCode(),
                $apiProcess->getSecondsRemaining(),
            );
        } catch (\TypeError) {
            throw new ApiFailureException();
        }
    }

    private function transformApiClassificationToClassificationModel(
        CsaClassificationsGetResponse200DataItem $classificationItem
    ): Classification {
        try {
            return new Classification(
                $classificationItem->getClassificationId(),
                $classificationItem->getClassificationPath(),
            );
        } catch (\TypeError) {
            throw new ApiFailureException();
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function showHeaders(string $file, array $queryParameters = []): array
    {
        try {
            $response = $this->client->showHeadersInputFile($file, $queryParameters);
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        return $response->getData();
    }

    /**
     * @throws ApiFailureException
     */
    public function showRunStorageUnspecified(): array
    {
        try {
            $response = $this->client->runStorageUnspecifiedFileCollection();
        } catch (UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }

        return $response->getData();
    }

    /**
     * @throws ApiFailureException
     */
    public function streamDataToInternalStorageKey(string $data, string $key): void
    {
        try {
            $this->client->streamToBucket($key, Utils::streamFor($data));
        } catch (UnexpectedStatusCodeException $exception) {
            throw ApiFailureException::withPrevious($exception);
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function streamToInternalStorageKey(StreamInterface $stream, string $key): void
    {
        try {
            $this->client->streamToBucket($key, $stream);
        } catch (UnexpectedStatusCodeException $exception) {
            throw ApiFailureException::withPrevious($exception);
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function streamFromInternalStorageKey(string $key): StreamInterface
    {
        try {
            $response = $this->client->executeEndpoint(new StreamFromBucketWithGuzzleStream($key));
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        return $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    public function streamDataToExchangeStorageKey(string $data, string $key): void
    {
        try {
            $this->client->runStorageUploadUnspecifiedFile($key, Utils::streamFor($data));
        } catch (UnexpectedStatusCodeException $exception) {
            throw ApiFailureException::withPrevious($exception);
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function streamToExchangeStorageKey(StreamInterface $stream, string $key): void
    {
        try {
            $this->client->runStorageUploadUnspecifiedFile($key, $stream);
        } catch (UnexpectedStatusCodeException $exception) {
            throw ApiFailureException::withPrevious($exception);
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function streamFromExchangeStorageKey(string $key): StreamInterface
    {
        try {
            $response = $this->client->executeEndpoint(new RunStorageStreamUnspecifiedFileWithGuzzleStream($key));
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        return $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    private function appendChunkTo(string $file, array $items, ?string $separator): void
    {
        $payload = ['data' => $items];

        if ($separator !== null) {
            $payload['meta'] = ['separator' => $separator];
        }

        try {
            $endpoint = new StreamToOutputFile($file, MessagePack::pack($payload));
            $this->client->executeRawEndpoint($endpoint);
        } catch (WriteToOutputFileBadRequestException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }

    /**
     * @throws ApiFailureException
     */
    private function streamChunkTo(string $file, \Generator $itemsGenerator): void
    {
        $streamedGenerator = function () use ($itemsGenerator) {
            foreach ($itemsGenerator as $item) {
                yield MessagePackDataCodec::pack($item);
            }
        };

        $endpoint = new StreamTo($file, Utils::streamFor($streamedGenerator()));

        try {
            $this->client->executeRawEndpoint($endpoint);
        } catch (WriteToOutputFileBadRequestException|UnexpectedStatusCodeException $e) {
            throw ApiFailureException::withPrevious($e);
        }
    }
}
