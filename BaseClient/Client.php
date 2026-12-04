<?php

namespace Productsup\CDE\ContainerApi\BaseClient;

class Client extends \Productsup\CDE\ContainerApi\BaseClient\Runtime\Client\Client
{
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\SaveEventLogsBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function saveEventLogs(?\Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\SaveEventLogs($requestBody), $fetch);
    }
    /**
     * @param string $level
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\AddLogBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\AddLogTooManyRequestsException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function addLog(string $level, ?\Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\AddLog($level, $requestBody), $fetch);
    }
    /**
     * @param string $level
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\AddNotificationBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\AddNotificationTooManyRequestsException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function addNotification(string $level, ?\Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\AddNotification($level, $requestBody), $fetch);
    }
    /**
     * @param string $remoteFile
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\BucketDeleteFileBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function bucketDeleteFile(string $remoteFile, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\BucketDeleteFile($remoteFile), $fetch);
    }
    /**
     * This endpoint is now deprecated and should no longer be used. Please use GET /buckets/stream/{key} instead.
     * @param string $remoteFile
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeDownloadBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function bucketExchangeDownload(string $remoteFile, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\BucketExchangeDownload($remoteFile), $fetch);
    }
    /**
     * @param string $key
     * @param array $accept Accept content header application/octet-stream|application/json
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamFromBucketBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamFromBucketNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function streamFromBucket(string $key, string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamFromBucket($key, $accept), $fetch);
    }
    /**
     * @param string $key
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamToBucketBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function streamToBucket(string $key, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamToBucket($key, $requestBody), $fetch);
    }
    /**
     * This endpoint is now deprecated and should no longer be used. Please use PUT /buckets/stream/{key} instead.
     * @param string $remoteFile
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\BucketExchangeUploadBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function bucketExchangeUpload(string $remoteFile, ?\Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\BucketExchangeUpload($remoteFile, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "classification-path"?: string, //Name of CSA (classification) column
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function csaClassificationsList(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\CsaClassificationsList($queryParameters), $fetch);
    }
    /**
     * Will return the row count of the file. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function itemsCountInputFile(string $type, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ItemsCountInputFile($type), $fetch);
    }
    /**
     * Will stream every item of the file in one response, framed as kind (1 byte) | length (uint32 big-endian) | payload. ITEM (0x01): one row as a MessagePack map, an array when the row keys are exactly 0..n-1. END (0x02): the item count as an unsigned 64-bit big-endian integer, the last frame of a complete stream. ERROR (0x03): a MessagePack {"message": ...} map, sent instead of END when the stream fails after the 200 response. Not available when the connector reads its input from a data store.
     * @param string $type
     * @param array{
     *    "show-hidden"?: bool, //Show (1) or hide (0) the columns whose names start with three underscores (___); hidden by default.
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     * @param array $accept Accept content header application/octet-stream|application/json
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function readInputFileStream(string $type, array $queryParameters = [], string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ReadInputFileStream($type, $queryParameters, $accept), $fetch);
    }
    /**
     * Will write every item of the request body to the file. The body is sent as application/octet-stream and framed as kind (1 byte) | length (uint32 big-endian) | payload. ITEM (0x01): one row as a MessagePack map, an array when the row keys are exactly 0..n-1. END (0x02): the item count as an unsigned 64-bit big-endian integer, the last frame. A body that does not end with a valid END frame writes nothing. Not available for output when the connector writes its output to a data store.
     * @param string $type
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamConflictException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteOutputFileStreamUnsupportedMediaTypeException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypeStreamPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function writeOutputFileStream(string $type, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteOutputFileStream($type, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "site_channel_id"?: string, //Site Channel ID
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ListOnTransportBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function listOnTransport(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ListOnTransport($queryParameters), $fetch);
    }
    /**
     * @param string $level
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteLogTooManyRequestsException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function writeLog(string $level, ?\Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteLog($level, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\PingGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function ping(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\Ping(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesLogPostResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function logAllProcesses(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\LogAllProcesses(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function showPendingProcesses(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ShowPendingProcesses(), $fetch);
    }
    /**
     * Display process details
     * @param string $uuid
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ShowProcessNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function showProcess(string $uuid, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ShowProcess($uuid), $fetch);
    }
    /**
     * Will return the next batch of items from the file, if no more: empty response. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "size"?: int, //Size of the batch (should be 0 < size < 1000), default 1
     *    "show-hidden"?: bool, //Show or hide columns with double underscore in name. Hidden by default
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBatchInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function readInputFileNextBatch(string $type, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ReadInputFileNextBatch($type, $queryParameters), $fetch);
    }
    /**
     * Will return the next item from the file, if no more: no-content response. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "show-hidden"?: bool, //Show or hide columns with double underscore in name. Hidden by default
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\ReadInputFileNextInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200|null : \Psr\Http\Message\ResponseInterface)
     */
    public function readInputFileNext(string $type, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ReadInputFileNext($type, $queryParameters), $fetch);
    }
    /**
     * Resetting the cursor means the next item/batch will start from the beginning again. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeRestartGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function restartCursorInputFile(string $type, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\RestartCursorInputFile($type), $fetch);
    }
    /**
     * Deprecated for file input: use GET /input/{type}/stream, which streams every item in one response. Data-store input keeps this route until its item stream exists. Will stream items from the input, if no more: empty response. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "size"?: int, //Size of the batch, from 1 to 1000; 1000 by default.
     *    "show-hidden"?: bool, //Show (1) or hide (0) the system columns, whose names start with three underscores (___) in input files and contain them in data stores; hidden by default.
     *    "classification-id"?: int, //Classification ID for CSA export-delta
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function streamFromInput(string $type, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamFromInput($type, $queryParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function runStorageUnspecifiedFileCollection(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\RunStorageUnspecifiedFileCollection(), $fetch);
    }
    /**
     * @param string $filename
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function runStorageStreamUnspecifiedFile(string $filename, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\RunStorageStreamUnspecifiedFile($filename), $fetch);
    }
    /**
     * @param string $filename
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\RunStorageUploadUnspecifiedFileConflictException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function runStorageUploadUnspecifiedFile(string $filename, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\RunStorageUploadUnspecifiedFile($filename, $requestBody), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\SaveAsyncFeedbackConfigBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function saveAsyncFeedbackConfig(?\Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\SaveAsyncFeedbackConfig($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200|null : \Psr\Http\Message\ResponseInterface)
     */
    public function showColumnOrder(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ShowColumnOrder(), $fetch);
    }
    /**
     * Show headers of input file. WARNING: Type "full" is deprecated. Use "input" instead.
     * @param string $type
     * @param array{
     *    "show-hidden"?: bool, //Show or hide headers with double underscore in name. Hidden by default
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function showHeadersInputFile(string $type, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\ShowHeadersInputFile($type, $queryParameters), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToInternalStorageBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function storeToInternalStorage(?\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StoreToInternalStorage($requestBody), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StoreToTransportBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function storeToTransport(?\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StoreToTransport($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiReadInputStreamOffsetsNotFoundException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiReadInputStreamOffsetsInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiInputStreamOffsetsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiReadInputStreamOffsets(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiReadInputStreamOffsets(), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiCommitInputStreamOffsetsInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiCommitInputStreamOffsetsInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiCommitInputStreamOffsets(?\Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiCommitInputStreamOffsetsInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiCommitInputStreamOffsets($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiReadInputStreamItemsInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiReadInputStreamItems(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiReadInputStreamItems(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\StreamApiStreamContextGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiShowStreamContext(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiShowStreamContext(), $fetch);
    }
    /**
     * @param array{
     *    "all"?: string, //With "true", delete all items from the output stream instead of the items in the request body.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteDeleteItemsToOutputStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiWriteDeleteItemsToOutputStream(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteDeleteItemsToOutputStream($queryParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteUpdateItemsToOutputStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiWriteUpdateItemsToOutputStream(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteUpdateItemsToOutputStream(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteCreateItemsToOutputStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiWriteCreateItemsToOutputStream(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteCreateItemsToOutputStream(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamApiWriteReplaceItemsToOutputStreamInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ?  : \Psr\Http\Message\ResponseInterface)
     */
    public function streamApiWriteReplaceItemsToOutputStream(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamApiWriteReplaceItemsToOutputStream(), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UploadToTransportBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202 : \Psr\Http\Message\ResponseInterface)
     */
    public function uploadToTransport(?\Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\UploadToTransport($requestBody), $fetch);
    }
    /**
     * Although this route works, it is intended to be use by a CLI command for maintenance reasons
     * @param string $type
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function closeOutputFile(string $type, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\CloseOutputFile($type), $fetch);
    }
    /**
     * Deprecated for file output: use POST /output/{type}/stream, which writes every item in one request. Data-store output keeps this route until its item stream exists.
     * @param string $type
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamToOutputBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamToOutputConflictException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\StreamToOutputInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function streamToOutput(string $type, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\StreamToOutput($type), $fetch);
    }
    /**
     * @param string $type
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteToOutputFileBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteToOutputFileConflictException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteToOutputFileInternalServerErrorException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function writeToOutputFile(string $type, ?\Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteToOutputFile($type, $requestBody), $fetch);
    }
    /**
     * @param null|\Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\WriteNestedToOutputDataStoreBadRequestException
     * @throws \Productsup\CDE\ContainerApi\BaseClient\Exception\UnexpectedStatusCodeException
     *
     * @return ($fetch is 'object' ? \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse201 : \Psr\Http\Message\ResponseInterface)
     */
    public function writeNestedToOutputDataStore(?\Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Productsup\CDE\ContainerApi\BaseClient\Endpoint\WriteNestedToOutputDataStore($requestBody), $fetch);
    }
    public static function create($httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Http\Discovery\Psr18ClientDiscovery::find();
            $plugins = [];
            if (count($additionalPlugins) > 0) {
                $plugins = array_merge($plugins, $additionalPlugins);
            }
            $httpClient = new \Http\Client\Common\PluginClient($httpClient, $plugins);
        }
        $requestFactory = \Http\Discovery\Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = \Http\Discovery\Psr17FactoryDiscovery::findStreamFactory();
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Productsup\CDE\ContainerApi\BaseClient\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true]))]);
        return new static($httpClient, $requestFactory, $serializer, $streamFactory);
    }
}
