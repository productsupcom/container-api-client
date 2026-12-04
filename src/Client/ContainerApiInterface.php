<?php

declare(strict_types=1);

namespace Productsup\CDE\ContainerApi;

use Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200;
use Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202;
use Productsup\CDE\ContainerApi\Exception\ApiFailureException;
use Productsup\CDE\ContainerApi\Exception\FileNotFoundException;
use Productsup\CDE\ContainerApi\Exception\LogFailed;
use Productsup\CDE\ContainerApi\Exception\NotificationFailed;
use Productsup\CDE\ContainerApi\Exception\UploadToTransportFailed;
use Productsup\CDE\ContainerApi\Model\Classification;
use Productsup\CDE\ContainerApi\Model\Process;
use Psr\Http\Message\StreamInterface;

interface ContainerApiInterface
{
    public const FILE_INPUT = 'input';
    public const FILE_NEW = 'new';
    public const FILE_MODIFIED = 'modified';
    public const FILE_UNCHANGED = 'unchanged';
    public const FILE_DELETED = 'deleted';
    public const FILE_OUTPUT = 'output';
    public const FILE_FEEDBACK = 'feedback';

    public const LOG_LEVEL_DEBUG = 'debug';
    public const LOG_LEVEL_INFO = 'info';
    public const LOG_LEVEL_NOTICE = 'notice';
    public const LOG_LEVEL_WARNING = 'warning';
    public const LOG_LEVEL_ERROR = 'error';
    public const LOG_LEVEL_CRITICAL = 'critical';
    public const LOG_LEVEL_ALERT = 'alert';
    public const LOG_LEVEL_EMERGENCY = 'emergency';
    public const LOG_LEVEL_SUCCESS = 'success';
    public const LOG_LEVEL_REPORT = 'report';

    public function yieldFromInputFile(array $queryParameters = []): \Traversable;

    public function yieldBatchFromInputFile(int $batchSize, array $queryParameters = []): \Traversable;

    public function yieldFromNewFile(array $queryParameters = []): \Traversable;

    public function yieldBatchFromNewFile(int $batchSize, array $queryParameters = []): \Traversable;

    public function yieldFromModifiedFile(array $queryParameters = []): \Traversable;

    public function yieldBatchFromModifiedFile(int $batchSize, array $queryParameters = []): \Traversable;

    public function yieldFromUnchangedFile(array $queryParameters = []): \Traversable;

    public function yieldBatchFromUnchangedFile(int $batchSize, array $queryParameters = []): \Traversable;

    public function yieldFromDeletedFile(array $queryParameters = []): \Traversable;

    public function yieldBatchFromDeletedFile(int $batchSize, array $queryParameters = []): \Traversable;

    public function appendToOutputFile(array $item): void;

    /**
     * @throws ApiFailureException
     */
    public function appendToOutputFileRawPayload(string $file, string $jsonPayload): void;

    public function appendManyToOutputFile(array $items): void;

    public function appendToFeedbackFile(array $item): void;

    public function appendManyToFeedbackFile(array $items): void;

    /**
     * @throws ApiFailureException
     */
    public function appendToFile(string $file, array $item, ?string $separator = null): void;

    /**
     * @throws ApiFailureException
     */
    public function appendManyToFile(string $file, array $items, ?string $separator = null): void;

    /**
     * @deprecated Use ContainerApiStream::streamFromFile(), which reads every item in one request.
     */
    public function streamFrom(string $file, array $queryParameters = []): \Generator;

    /**
     * @deprecated Use ContainerApiStream::streamFromFile(), which reads every item in one request.
     */
    public function streamFromInput(array $queryParameters = []): \Generator;

    /**
     * @deprecated Use ContainerApiStream::streamToFile(), which writes every item in one request.
     *
     * @throws ApiFailureException
     */
    public function streamTo(string $file, \Generator $itemsGenerator): void;

    /**
     * @deprecated Use ContainerApiStream::streamToFile(), which writes every item in one request.
     */
    public function streamToOutput(\Generator $itemsGenerator): void;

    /**
     * @throws FileNotFoundException
     * @throws ApiFailureException
     */
    public function yieldFromFile(string $file, array $queryParameters = []): \Traversable;

    /**
     * @throws FileNotFoundException
     * @throws ApiFailureException
     */
    public function nextFromFile(string $file, array $queryParameters = []): ?InputTypeNextGetResponse200;

    /**
     * @throws ApiFailureException
     * @throws FileNotFoundException
     */
    public function yieldBatchFromFile(string $file, array $queryParameters = []): \Traversable;

    public function restartInputFileCursor(string $file): void;

    public function isLive(): bool;

    public function storeToInternalStorage(string $localPath, string $remotePath): string;

    /**
     * @throws LogFailed
     */
    public function log(string $level, string $message, array $context = []): void;

    /**
     * @throws LogFailed
     */
    public function sendLog(string $level, string $message, array $context = []): void;

    /**
     * @throws NotificationFailed
     */
    public function sendNotification(string $level, string $message, array $context = []): void;

    /**
     * @throws ApiFailureException
     */
    public function saveEventLogRawPayload(string $jsonPayload): void;

    public function debug(string $message, array $context = []): void;

    public function info(string $message, array $context = []): void;

    public function notice(string $message, array $context = []): void;

    public function warning(string $message, array $context = []): void;

    public function error(string $message, array $context = []): void;

    public function critical(string $message, array $context = []): void;

    public function alert(string $message, array $context = []): void;

    public function emergency(string $message, array $context = []): void;

    public function success(string $message, array $context = []): void;

    public function report(string $message, array $context = []): void;

    /** @return Process[] */
    public function listPendingProcesses(): array;

    public function countItemsFromInputFile(): int;

    public function countItemsFromNewFile(): int;

    public function countItemsFromModifiedFile(): int;

    public function countItemsFromUnchangedFile(): int;

    public function countItemsFromDeletedFile(): int;

    public function countItemsFromFile(string $file): int;

    public function showColumnsOrder(): ?array;

    public function showProcess(string $uuid): Process;

    /** @return Classification[] */
    public function listClassifications(array $queryParameters = []): array;

    public function uploadObjectFromExchangeFolderToBucket(string $pathToLocalFile, string $remoteBucketKey): string;

    /**
     * @throws UploadToTransportFailed
     */
    public function uploadToTransport(
        string  $pathToLocalFile,
        string  $remoteFilePath,
        ?string $contentType = null,
        ?int    $expiryDays = null,
        bool    $skipIfUnchanged = false,
    ): UploadToTransportPostResponse202;

    /**
     * @return array<int, mixed>
     *
     * @throws ApiFailureException
     */
    public function listOnTransport(array $queryParameters = []): array;

    public function downloadObjectFromBucketToExchangeFolder(string $remoteBucketKey): string;

    public function deleteObjectFromBucket(string $remoteBucketKey): void;

    public function saveAsyncFeedbackConfig(array $connectorConfig, array $serviceConfig = []): string;

    public function showHeaders(string $file): array;

    public function showRunStorageUnspecified(): array;

    public function streamDataToInternalStorageKey(string $data, string $key): void;

    public function streamToInternalStorageKey(StreamInterface $stream, string $key): void;

    /**
     * @throws ApiFailureException
     */
    public function streamFromInternalStorageKey(string $key): StreamInterface;

    /**
     * @throws ApiFailureException
     */
    public function streamDataToExchangeStorageKey(string $data, string $key): void;

    /**
     * @throws ApiFailureException
     */
    public function streamToExchangeStorageKey(StreamInterface $stream, string $key): void;

    /**
     * @throws ApiFailureException
     */
    public function streamFromExchangeStorageKey(string $key): StreamInterface;

    /**
     * @throws ApiFailureException
     */
    public function readInputStreamItems(): StreamInterface;

    /**
     * @throws ApiFailureException
     */
    public function writeCreateItemsToOutputStream(StreamInterface $payload): void;

    /**
     * @throws ApiFailureException
     */
    public function writeUpdateItemsToOutputStream(StreamInterface $payload): void;

    /**
     * @throws ApiFailureException
     */
    public function writeReplaceItemsToOutputStream(StreamInterface $payload): void;

    /**
     * @throws ApiFailureException
     */
    public function writeDeleteItemsToOutputStream(StreamInterface $payload): void;

    /**
     * @throws ApiFailureException
     */
    public function deleteAllFromOutputStream(): void;

    /**
     * @throws ApiFailureException
     */
    public function readInputStreamOffsets(): string;

    /**
     * @throws ApiFailureException
     */
    public function commitInputStreamOffsets(string $jsonPayload): void;

    /**
     * @return array{input_stream_id?: string, output_stream_id?: string}
     *
     * @throws ApiFailureException
     */
    public function readStreamContext(): array;
}
