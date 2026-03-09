<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\CheckArray;
use Productsup\CDE\ContainerApi\BaseClient\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\HttpKernel\Kernel;

if (!class_exists(Kernel::class) or (Kernel::MAJOR_VERSION >= 7 or Kernel::MAJOR_VERSION === 6 and Kernel::MINOR_VERSION === 4)) {
    class WriteNestedToOutputDataStoreInputDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
        public function normalize(mixed $object, string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            if ($object->isInitialized('productID') && null !== $object->getProductID()) {
                $data['ProductID'] = $object->getProductID();
            }
            if ($object->isInitialized('productName') && null !== $object->getProductName()) {
                $data['ProductName'] = $object->getProductName();
            }
            if ($object->isInitialized('nested') && null !== $object->getNested()) {
                $values = [];
                foreach ($object->getNested() as $value) {
                    $values[] = $this->normalizer->normalize($value, 'json', $context);
                }
                $data['nested'] = $values;
            }
            if ($object->isInitialized('restrictedData') && null !== $object->getRestrictedData()) {
                $data['___restricted_data'] = $object->getRestrictedData();
            }
            foreach ($object as $key => $value_1) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value_1;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => false];
        }
    }
} else {
    class WriteNestedToOutputDataStoreInputDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class;
        }
        /**
         * @return mixed
         * @param mixed $data
         * @param mixed $type
         * @param null|mixed $format
         */
        public function denormalize($data, $type, $format = null, array $context = [])
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
        /**
         * @return array|string|int|float|bool|\ArrayObject|null
         * @param mixed $object
         * @param null|mixed $format
         */
        public function normalize($object, $format = null, array $context = [])
        {
            $data = [];
            if ($object->isInitialized('productID') && null !== $object->getProductID()) {
                $data['ProductID'] = $object->getProductID();
            }
            if ($object->isInitialized('productName') && null !== $object->getProductName()) {
                $data['ProductName'] = $object->getProductName();
            }
            if ($object->isInitialized('nested') && null !== $object->getNested()) {
                $values = [];
                foreach ($object->getNested() as $value) {
                    $values[] = $this->normalizer->normalize($value, 'json', $context);
                }
                $data['nested'] = $values;
            }
            if ($object->isInitialized('restrictedData') && null !== $object->getRestrictedData()) {
                $data['___restricted_data'] = $object->getRestrictedData();
            }
            foreach ($object as $key => $value_1) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value_1;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\WriteNestedToOutputDataStoreInputDataItem::class => false];
        }
    }
}
