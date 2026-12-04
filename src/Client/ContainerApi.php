<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use GuzzleHttp\Psr7\Utils;
use MessagePack\MessagePack;
use Monolog\Formatter\FormatterInterface;
use Monolog\Formatter\NormalizerFormatter;
use Productsup\CDE\ContainerApi\BaseClient\Client;
use Productsup\CDE\ContainerApi\BaseClient\Endpoint\ListOnTransport;
use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiReadInputStreamOffsets;
use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiShowStreamContext;
use Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteDeleteItemsToOutputStream;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddLogBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddLogTooManyRequestsException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddNotificationBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\AddNotificationTooManyRequestsException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketDeleteFileBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeDownloadBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeUploadBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchInternalServerErrorException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextInternalServerErrorException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\RunStorageUploadUnspecifiedFileConflictException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\SaveAsyncFeedbackConfigBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\ShowProcessNotFoundException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToInternalStorageBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\StreamToBucketBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\UploadToTransportBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogBadRequestException;
use Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogTooManyRequestsException;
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
use Productsup\CDE\ContainerApi\EndpointOverride\CommitInputStreamOffsetsRawPayload;
use Productsup\CDE\ContainerApi\EndpointOverride\ReadInputStreamItemsWithGuzzleStream;
use Productsup\CDE\ContainerApi\EndpointOverride\RunStorageStreamUnspecifiedFileWithGuzzleStream;
use Productsup\CDE\ContainerApi\EndpointOverride\SaveEventLogsRawPayload;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamFromBucketWithGuzzleStream;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamFrom;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamFromFile;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamTo;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamToFile;
use Productsup\CDE\ContainerApi\EndpointOverride\StreamToOutputFile;
use Productsup\CDE\ContainerApi\EndpointOverride\WriteOutputStreamItemsRawPayload;
use Productsup\CDE\ContainerApi\EndpointOverride\WriteToOutputFileRawPayload;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\Exception\DeleteObjectFromBucketFailed;
use Productsup\CDE\ContainerApi\Exception\DownloadObjectFromBucketToExchangeFolderFailed;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\FileStreamCorrupted;
use Productsup\CDE\ContainerApi\Exception\FileStreamFailed;
use Productsup\CDE\ContainerApi\Exception\FileStreamRejected;
use Productsup\CDE\ContainerApi\Exception\FileStreamTruncated;
use Productsup\CDE\ContainerApi\Exception\LogFailed;
use Productsup\CDE\ContainerApi\Exception\NotificationFailed;
use Productsup\CDE\ContainerApi\Exception\ProcessNotFoundException;
use Productsup\CDE\ContainerApi\Exception\SaveAsyncFeedbackConfigFailed;
use Productsup\CDE\ContainerApi\Exception\StoreFileFailed;
use Productsup\CDE\ContainerApi\Exception\UploadObjectFromExchangeFolderToBucketFailed;
use Productsup\CDE\ContainerApi\Exception\UploadToTransportFailed;
use Productsup\CDE\ContainerApi\Model\Classification;
use Productsup\CDE\ContainerApi\Model\Process;
use Productsup\CDE\ContainerApi\Stream\ItemsGeneratorFailed;
use Productsup\CDE\ContainerApi\Stream\ItemStreamCodec;
use Productsup\CDE\ContainerApi\Stream\MessagePackDataCodec;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class ContainerApi implements ContainerApiInterface, ContainerApiStream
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

    /**
     * @throws FileNotFoundException
     * @throws ApiFailureException
     */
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
        } catch (ReadInputFileNextBadRequestException|ReadInputFileNextInternalServerErrorException|UnexpectedStatusCodeException $exception) {
            throw ApiFailureException::withPrevious($exception);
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

    /**
     * @deprecated Use ContainerApiStream::streamFromFile(), which reads every item in one request.
     */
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
            } catch (\Exception $e) {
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

    /**
     * @throws ApiFailureException
     */
    public function appendToFile(string $file, array $item, ?string $separator = null): void
    {
        $this->appendChunkTo($file, [$item], $separator);
    }

    /**
     * @throws ApiFailureException
     */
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

    /**
     * @deprecated Use ContainerApiStream::streamToFile(), which writes every item in one request.
     *
     * @throws ApiFailureException
     */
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
     *
     * @throws ApiFailureException
     */
    public function appendToOutputFileRawPayload(string $file, string $jsonPayload): void
    {
        $endpoint = new WriteToOutputFileRawPayload($file, $jsonPayload);

        $response = $this->client->executeRawEndpoint($endpoint);
        $this->rejectFailedResponse($response);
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

    /**
     * @throws LogFailed
     */
    public function log(string $level, string $message, array $context = []): void
    {
        $body = (new WriteLogInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->writeLog($level, $body);
        } catch (WriteLogBadRequestException|WriteLogTooManyRequestsException|UnexpectedStatusCodeException $exception) {
            throw LogFailed::withPrevious($exception);
        }
    }

    /**
     * @throws LogFailed
     */
    public function sendLog(string $level, string $message, array $context = []): void
    {
        $body = (new AddLogInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->addLog($level, $body);
        } catch (AddLogBadRequestException|AddLogTooManyRequestsException|UnexpectedStatusCodeException $exception) {
            throw LogFailed::withPrevious($exception);
        }
    }

    /**
     * @throws NotificationFailed
     */
    public function sendNotification(string $level, string $message, array $context = []): void
    {
        $body = (new AddNotificationInput())
            ->setMessage($message)
            ->setContext($this->formatter->format($context));

        try {
            $this->client->addNotification($level, $body);
        } catch (AddNotificationBadRequestException|AddNotificationTooManyRequestsException|UnexpectedStatusCodeException $exception) {
            throw NotificationFailed::withPrevious($exception);
        }
    }

    /**
     * @throws ApiFailureException
     */
    public function saveEventLogRawPayload(string $jsonPayload): void
    {
        $endpoint = new SaveEventLogsRawPayload($jsonPayload);

        $response = $this->client->executeRawEndpoint($endpoint);
        $this->rejectFailedResponse($response);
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

    /**
     * @throws UploadToTransportFailed
     */
    public function uploadToTransport(
        string  $pathToLocalFile,
        string  $remoteFilePath,
        ?string $contentType = null,
        ?int    $expiryDays = null,
        bool    $skipIfUnchanged = false,
    ): UploadToTransportPostResponse202 {
        // The generated normalizer leaves a null value out of the request body.
        $body = (new UploadToTransportInput())
            ->setSourceFile($pathToLocalFile)
            ->setRemoteFile($remoteFilePath)
            ->setContentType($contentType)
            ->setExpiryDays($expiryDays);

        // Sent only when asked for, so a call without the optional arguments keeps the request body it had.
        if ($skipIfUnchanged) {
            $body->setSkipIfUnchanged(true);
        }

        try {
            $response = $this->client->uploadToTransport($body);
        } catch (UploadToTransportBadRequestException|UnexpectedStatusCodeException $e) {
            throw UploadToTransportFailed::withPrevious($e);
        }

        if (!$response instanceof UploadToTransportPostResponse202) {
            throw new UploadToTransportFailed();
        }

        return $response;
    }

    /**
     * @return array<int, mixed>
     *
     * @throws ApiFailureException
     */
    public function listOnTransport(array $queryParameters = []): array
    {
        try {
            $response = $this->client->executeRawEndpoint(new ListOnTransport($queryParameters));
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);

        $decoded = json_decode((string) $response->getBody(), true);
        $data = $decoded['data'] ?? [];

        return is_array($data) ? $data : [];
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
        } catch (StreamToBucketBadRequestException|UnexpectedStatusCodeException $exception) {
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
        } catch (StreamToBucketBadRequestException|UnexpectedStatusCodeException $exception) {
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

        $this->rejectFailedResponse($response);

        return $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    public function streamDataToExchangeStorageKey(string $data, string $key): void
    {
        try {
            $this->client->runStorageUploadUnspecifiedFile($key, Utils::streamFor($data));
        } catch (RunStorageUploadUnspecifiedFileConflictException|UnexpectedStatusCodeException $exception) {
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
        } catch (RunStorageUploadUnspecifiedFileConflictException|UnexpectedStatusCodeException $exception) {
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

        $this->rejectFailedResponse($response);

        return $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    public function readInputStreamItems(): StreamInterface
    {
        try {
            $response = $this->client->executeEndpoint(new ReadInputStreamItemsWithGuzzleStream());
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);

        return $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    public function writeCreateItemsToOutputStream(StreamInterface $payload): void
    {
        $this->writeToOutputStream('POST', $payload);
    }

    /**
     * @throws ApiFailureException
     */
    public function writeUpdateItemsToOutputStream(StreamInterface $payload): void
    {
        $this->writeToOutputStream('PATCH', $payload);
    }

    /**
     * @throws ApiFailureException
     */
    public function writeReplaceItemsToOutputStream(StreamInterface $payload): void
    {
        $this->writeToOutputStream('PUT', $payload);
    }

    /**
     * @throws ApiFailureException
     */
    public function writeDeleteItemsToOutputStream(StreamInterface $payload): void
    {
        $this->writeToOutputStream('DELETE', $payload);
    }

    /**
     * @throws ApiFailureException
     */
    public function deleteAllFromOutputStream(): void
    {
        $endpoint = new StreamApiWriteDeleteItemsToOutputStream(['all' => 'true']);

        try {
            $response = $this->client->executeRawEndpoint($endpoint);
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);
    }

    /**
     * @throws ApiFailureException
     */
    public function readInputStreamOffsets(): string
    {
        try {
            $response = $this->client->executeRawEndpoint(new StreamApiReadInputStreamOffsets());
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);

        return (string) $response->getBody();
    }

    /**
     * @throws ApiFailureException
     */
    public function commitInputStreamOffsets(string $jsonPayload): void
    {
        try {
            $response = $this->client->executeRawEndpoint(new CommitInputStreamOffsetsRawPayload($jsonPayload));
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);
    }

    /**
     * @return array{input_stream_id?: string, output_stream_id?: string}
     *
     * @throws ApiFailureException
     */
    public function readStreamContext(): array
    {
        try {
            $response = $this->client->executeRawEndpoint(new StreamApiShowStreamContext());
        } catch (\Exception $exception) {
            throw ApiFailureException::withPrevious($exception);
        }

        $this->rejectFailedResponse($response);

        $decoded = json_decode((string) $response->getBody(), true);
        $context = $decoded['data'] ?? [];

        return is_array($context) ? $context : [];
    }

    /**
     * @return \Generator<int, array<array-key, mixed>>
     *
     * @throws FileNotFoundException
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     * @throws FileStreamFailed
     * @throws FileStreamCorrupted
     */
    public function streamFromFile(string $file, array $queryParameters = []): \Generator
    {
        $itemStream = $this->openFileStream(new StreamFromFile($file, $queryParameters));

        yield from self::itemsFrom($itemStream);
    }

    /**
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     */
    public function streamToFile(string $file, \Generator $items): void
    {
        if (!$items->valid()) {
            return;
        }

        $this->sendFileStream(new StreamToFile($file, Utils::streamFor(self::frames($items))));
    }

    /**
     * @throws ApiFailureException
     */
    private function writeToOutputStream(string $httpMethod, StreamInterface $payload): void
    {
        $endpoint = new WriteOutputStreamItemsRawPayload($httpMethod, $payload);

        $response = $this->client->executeRawEndpoint($endpoint);
        $this->rejectFailedResponse($response);
    }

    /**
     * @throws ApiFailureException
     */
    private function rejectFailedResponse(ResponseInterface $response): void
    {
        if ($response->getStatusCode() < 400) {
            return;
        }

        throw ApiFailureException::withPrevious(
            new UnexpectedStatusCodeException($response->getStatusCode(), (string) $response->getBody()),
        );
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

        $endpoint = new StreamToOutputFile($file, MessagePack::pack($payload));

        $response = $this->client->executeRawEndpoint($endpoint);
        $this->rejectFailedResponse($response);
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

        $response = $this->client->executeRawEndpoint($endpoint);
        $this->rejectFailedResponse($response);
    }

    /**
     * @throws FileNotFoundException
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     */
    private function openFileStream(StreamFromFile $endpoint): StreamInterface
    {
        try {
            return $this->client->executeEndpoint($endpoint);
        } catch (ClientExceptionInterface $exception) {
            throw FileStreamTruncated::afterTransferFailure($exception);
        }
    }

    /**
     * @throws FileStreamRejected
     * @throws FileStreamTruncated
     */
    private function sendFileStream(StreamToFile $endpoint): void
    {
        try {
            $this->client->executeEndpoint($endpoint);
        } catch (ItemsGeneratorFailed $exception) {
            throw $exception->thrown();
        } catch (ClientExceptionInterface $exception) {
            throw FileStreamTruncated::afterTransferFailure($exception);
        }
    }

    /**
     * @return \Generator<int, array<array-key, mixed>>
     *
     * @throws FileStreamTruncated
     * @throws FileStreamFailed
     * @throws FileStreamCorrupted
     */
    private static function itemsFrom(StreamInterface $itemStream): \Generator
    {
        try {
            yield from ItemStreamCodec::items($itemStream);
        } catch (\RuntimeException $exception) {
            throw FileStreamTruncated::afterTransferFailure($exception);
        }
    }

    /**
     * @return \Generator<int, string>
     *
     * @throws ItemsGeneratorFailed
     */
    private static function frames(\Generator $items): \Generator
    {
        $itemCount = 0;
        while ($items->valid()) {
            yield ItemStreamCodec::packItem($items->current());
            $itemCount++;
            self::advance($items);
        }

        yield ItemStreamCodec::packEnd($itemCount);
    }

    /**
     * @throws ItemsGeneratorFailed
     */
    private static function advance(\Generator $items): void
    {
        try {
            $items->next();
        } catch (\Throwable $thrown) {
            throw ItemsGeneratorFailed::wrapping($thrown);
        }
    }
}
