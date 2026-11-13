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

class WriteNestedToOutputDataStoreInputDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('___restricted_data', $data) && \is_int($data['___restricted_data'])) {
            $data['___restricted_data'] = (bool) $data['___restricted_data'];
        }
        if (\array_key_exists('ProductID', $data) && $data['ProductID'] !== null) {
            $object->setProductID($data['ProductID']);
            unset($data['ProductID']);
        } elseif (\array_key_exists('ProductID', $data) && $data['ProductID'] === null) {
            $object->setProductID(null);
        }
        if (\array_key_exists('ProductName', $data) && $data['ProductName'] !== null) {
            $object->setProductName($data['ProductName']);
            unset($data['ProductName']);
        } elseif (\array_key_exists('ProductName', $data) && $data['ProductName'] === null) {
            $object->setProductName(null);
        }
        if (\array_key_exists('nested', $data) && $data['nested'] !== null) {
            $values = [];
            foreach ($data['nested'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItemNestedItem::class, 'json', $context);
            }
            $object->setNested($values);
            unset($data['nested']);
        } elseif (\array_key_exists('nested', $data) && $data['nested'] === null) {
            $object->setNested(null);
        }
        if (\array_key_exists('___restricted_data', $data) && $data['___restricted_data'] !== null) {
            $object->setRestrictedData($data['___restricted_data']);
            unset($data['___restricted_data']);
        } elseif (\array_key_exists('___restricted_data', $data) && $data['___restricted_data'] === null) {
            $object->setRestrictedData(null);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('productID') && null !== $data->getProductID()) {
            $dataArray['ProductID'] = $data->getProductID();
        }
        if ($data->isInitialized('productName') && null !== $data->getProductName()) {
            $dataArray['ProductName'] = $data->getProductName();
        }
        if ($data->isInitialized('nested') && null !== $data->getNested()) {
            $values = [];
            foreach ($data->getNested() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $dataArray['nested'] = $values;
        }
        if ($data->isInitialized('restrictedData') && null !== $data->getRestrictedData()) {
            $dataArray['___restricted_data'] = $data->getRestrictedData();
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => false];
    }
}
