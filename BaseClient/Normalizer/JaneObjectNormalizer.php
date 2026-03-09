<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Normalizer;

use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\CheckArray;
use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\HttpKernel\Kernel;

if (!class_exists(Kernel::class) or (Kernel::MAJOR_VERSION >= 7 or Kernel::MAJOR_VERSION === 6 and Kernel::MINOR_VERSION === 4)) {
    class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        protected $normalizers = [

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputAdditionalUserInfoNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputEventsItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItemContext::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputEventsItemContextNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AddLogInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AddNotificationInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketExchangeUploadInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteLogInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputDataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItemNestedItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputDataItemNestedItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveAsyncFeedbackConfigInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToInternalStorageInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteToOutputFileInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteToOutputFileInputMetaNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsDeleteRemoteFileDeleteResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsDeleteRemoteFileDeleteResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsStreamKeyPutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\CsaClassificationsGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\CsaClassificationsGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeCountGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeCountGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ListOnTransportGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ListOnTransportGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\PingGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\PingGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesLogPostResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesLogPostResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesPendingGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesPendingGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse500::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse500Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse500::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse500Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeRestartGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeRestartGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedFilenamePutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ExportsColumnsOrderGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ExportsColumnsOrderGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeHeadersGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse202DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse202DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StreamOutputTypePostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse400ErrorsNormalizer::class,

            \Jane\Component\JsonSchemaRuntime\Reference::class => \Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\ReferenceNormalizer::class,
        ];
        protected $normalizersCache = [];
        public function supportsDenormalization($data, $type, $format = null, array $context = []): bool
        {
            return array_key_exists($type, $this->normalizers);
        }
        public function supportsNormalization($data, $format = null, array $context = []): bool
        {
            return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
        }
        public function normalize(mixed $object, string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
        {
            $normalizerClass = $this->normalizers[get_class($object)];
            $normalizer = $this->getNormalizer($normalizerClass);
            return $normalizer->normalize($object, $format, $context);
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            $denormalizerClass = $this->normalizers[$type];
            $denormalizer = $this->getNormalizer($denormalizerClass);
            return $denormalizer->denormalize($data, $type, $format, $context);
        }
        private function getNormalizer(string $normalizerClass)
        {
            return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
        }
        private function initNormalizer(string $normalizerClass)
        {
            $normalizer = new $normalizerClass();
            $normalizer->setNormalizer($this->normalizer);
            $normalizer->setDenormalizer($this->denormalizer);
            $this->normalizersCache[$normalizerClass] = $normalizer;
            return $normalizer;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [

                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItemContext::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItemNestedItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\PingGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesLogPostResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse500::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse500::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeRestartGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400Errors::class => false,
                \Jane\Component\JsonSchemaRuntime\Reference::class => false,
            ];
        }
    }
} else {
    class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        protected $normalizers = [

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputAdditionalUserInfoNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputEventsItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItemContext::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveEventLogsInputEventsItemContextNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AddLogInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AddNotificationInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketExchangeUploadInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteLogInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputDataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItemNestedItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteNestedToOutputDataStoreInputDataItemNestedItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\SaveAsyncFeedbackConfigInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToInternalStorageInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteToOutputFileInputNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\WriteToOutputFileInputMetaNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityEventLogsPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityLogsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ActivityNotificationsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsDeleteRemoteFileDeleteResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsDeleteRemoteFileDeleteResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeDownloadRemoteFileGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsStreamKeyPutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\BucketsExchangeUploadRemoteFilePutResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\CsaClassificationsGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\CsaClassificationsGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeCountGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeCountGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ListOnTransportGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ListOnTransportGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\LogsLevelPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\PingGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\PingGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesLogPostResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesLogPostResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesPendingGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesPendingGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ProcessesUuidGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse500::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextBatchGetResponse500Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse404Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse500::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeNextGetResponse500Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeRestartGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\InputTypeRestartGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200DataItem::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedGetResponse200DataItemNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\RunStorageUnspecifiedFilenamePutResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\AsyncFeedbackConfigPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ExportsColumnsOrderGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ExportsColumnsOrderGetResponse200DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\ItemsTypeHeadersGetResponse200Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse202DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StorageInternalPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202Data::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse202DataNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StoreToTransportPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse202Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\UploadToTransportPostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\StreamOutputTypePostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputTypePostResponse400ErrorsNormalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse201::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse201Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse400Normalizer::class,

            \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400Errors::class => \Productsup\CDE\ContainerApi\BaseClient\Normalizer\OutputOutputNestedPostResponse400ErrorsNormalizer::class,

            \Jane\Component\JsonSchemaRuntime\Reference::class => \Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\ReferenceNormalizer::class,
        ];
        protected $normalizersCache = [];
        public function supportsDenormalization($data, $type, $format = null, array $context = []): bool
        {
            return array_key_exists($type, $this->normalizers);
        }
        public function supportsNormalization($data, $format = null, array $context = []): bool
        {
            return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
        }
        /**
         * @return array|string|int|float|bool|\ArrayObject|null
         * @param mixed $object
         * @param null|mixed $format
         */
        public function normalize($object, $format = null, array $context = [])
        {
            $normalizerClass = $this->normalizers[get_class($object)];
            $normalizer = $this->getNormalizer($normalizerClass);
            return $normalizer->normalize($object, $format, $context);
        }
        /**
         * @return mixed
         * @param mixed $data
         * @param mixed $type
         * @param null|mixed $format
         */
        public function denormalize($data, $type, $format = null, array $context = [])
        {
            $denormalizerClass = $this->normalizers[$type];
            $denormalizer = $this->getNormalizer($denormalizerClass);
            return $denormalizer->denormalize($data, $type, $format, $context);
        }
        private function getNormalizer(string $normalizerClass)
        {
            return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
        }
        private function initNormalizer(string $normalizerClass)
        {
            $normalizer = new $normalizerClass();
            $normalizer->setNormalizer($this->normalizer);
            $normalizer->setDenormalizer($this->denormalizer);
            $this->normalizersCache[$normalizerClass] = $normalizer;
            return $normalizer;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [

                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItemContext::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AddLogInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AddNotificationInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketExchangeUploadInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteLogInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItemNestedItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityLogsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityNotificationsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsDeleteRemoteFileDeleteResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeDownloadRemoteFileGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsStreamKeyPutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\BucketsExchangeUploadRemoteFilePutResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\CsaClassificationsGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeCountGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ListOnTransportGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\LogsLevelPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\PingGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesLogPostResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesPendingGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ProcessesUuidGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextBatchGetResponse500::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse404::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeNextGetResponse500::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\InputTypeRestartGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedGetResponse200DataItem::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\AsyncFeedbackConfigPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ExportsColumnsOrderGetResponse200Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\ItemsTypeHeadersGetResponse200::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse202Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StorageInternalPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse202Data::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToTransportPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse202::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportPostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\StreamOutputTypePostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputTypePostResponse400Errors::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse201::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400::class => false,
                \Productsup\CDE\ContainerApi\BaseClient\Model\OutputOutputNestedPostResponse400Errors::class => false,
                \Jane\Component\JsonSchemaRuntime\Reference::class => false,
            ];
        }
    }
}
