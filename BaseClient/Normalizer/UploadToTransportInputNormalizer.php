<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\CheckArray;
use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class UploadToTransportInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('skip_if_unchanged', $data) && \is_int($data['skip_if_unchanged'])) {
            $data['skip_if_unchanged'] = (bool) $data['skip_if_unchanged'];
        }
        if (\array_key_exists('source_file', $data) && $data['source_file'] !== null) {
            $object->setSourceFile($data['source_file']);
            unset($data['source_file']);
        } elseif (\array_key_exists('source_file', $data) && $data['source_file'] === null) {
            $object->setSourceFile(null);
        }
        if (\array_key_exists('remote_file', $data) && $data['remote_file'] !== null) {
            $object->setRemoteFile($data['remote_file']);
            unset($data['remote_file']);
        } elseif (\array_key_exists('remote_file', $data) && $data['remote_file'] === null) {
            $object->setRemoteFile(null);
        }
        if (\array_key_exists('content_type', $data) && $data['content_type'] !== null) {
            $object->setContentType($data['content_type']);
            unset($data['content_type']);
        } elseif (\array_key_exists('content_type', $data) && $data['content_type'] === null) {
            $object->setContentType(null);
        }
        if (\array_key_exists('expiry_days', $data) && $data['expiry_days'] !== null) {
            $object->setExpiryDays($data['expiry_days']);
            unset($data['expiry_days']);
        } elseif (\array_key_exists('expiry_days', $data) && $data['expiry_days'] === null) {
            $object->setExpiryDays(null);
        }
        if (\array_key_exists('skip_if_unchanged', $data) && $data['skip_if_unchanged'] !== null) {
            $object->setSkipIfUnchanged($data['skip_if_unchanged']);
            unset($data['skip_if_unchanged']);
        } elseif (\array_key_exists('skip_if_unchanged', $data) && $data['skip_if_unchanged'] === null) {
            $object->setSkipIfUnchanged(null);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('sourceFile') && null !== $data->getSourceFile()) {
            $dataArray['source_file'] = $data->getSourceFile();
        }
        if ($data->isInitialized('remoteFile') && null !== $data->getRemoteFile()) {
            $dataArray['remote_file'] = $data->getRemoteFile();
        }
        if ($data->isInitialized('contentType') && null !== $data->getContentType()) {
            $dataArray['content_type'] = $data->getContentType();
        }
        if ($data->isInitialized('expiryDays') && null !== $data->getExpiryDays()) {
            $dataArray['expiry_days'] = $data->getExpiryDays();
        }
        if ($data->isInitialized('skipIfUnchanged') && null !== $data->getSkipIfUnchanged()) {
            $dataArray['skip_if_unchanged'] = $data->getSkipIfUnchanged();
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Productsup\CDE\ContainerApi\BaseClient\Model\UploadToTransportInput::class => false];
    }
}
