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
    class WriteToOutputFileInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('meta', $data) && $data['meta'] !== null) {
                $object->setMeta($this->denormalizer->denormalize($data['meta'], \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class, 'json', $context));
                unset($data['meta']);
            } elseif (\array_key_exists('meta', $data) && $data['meta'] === null) {
                $object->setMeta(null);
            }
            if (\array_key_exists('data', $data) && $data['data'] !== null) {
                $values = [];
                foreach ($data['data'] as $value) {
                    $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                    foreach ($value as $key => $value_1) {
                        $values_1[$key] = $value_1;
                    }
                    $values[] = $values_1;
                }
                $object->setData($values);
                unset($data['data']);
            } elseif (\array_key_exists('data', $data) && $data['data'] === null) {
                $object->setData(null);
            }
            foreach ($data as $key_1 => $value_2) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $object[$key_1] = $value_2;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            if ($object->isInitialized('meta') && null !== $object->getMeta()) {
                $data['meta'] = $this->normalizer->normalize($object->getMeta(), 'json', $context);
            }
            if ($object->isInitialized('data') && null !== $object->getData()) {
                $values = [];
                foreach ($object->getData() as $value) {
                    $values_1 = [];
                    foreach ($value as $key => $value_1) {
                        $values_1[$key] = $value_1;
                    }
                    $values[] = $values_1;
                }
                $data['data'] = $values;
            }
            foreach ($object as $key_1 => $value_2) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $data[$key_1] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => false];
        }
    }
} else {
    class WriteToOutputFileInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class;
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
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('meta', $data) && $data['meta'] !== null) {
                $object->setMeta($this->denormalizer->denormalize($data['meta'], \Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInputMeta::class, 'json', $context));
                unset($data['meta']);
            } elseif (\array_key_exists('meta', $data) && $data['meta'] === null) {
                $object->setMeta(null);
            }
            if (\array_key_exists('data', $data) && $data['data'] !== null) {
                $values = [];
                foreach ($data['data'] as $value) {
                    $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                    foreach ($value as $key => $value_1) {
                        $values_1[$key] = $value_1;
                    }
                    $values[] = $values_1;
                }
                $object->setData($values);
                unset($data['data']);
            } elseif (\array_key_exists('data', $data) && $data['data'] === null) {
                $object->setData(null);
            }
            foreach ($data as $key_1 => $value_2) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $object[$key_1] = $value_2;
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
            if ($object->isInitialized('meta') && null !== $object->getMeta()) {
                $data['meta'] = $this->normalizer->normalize($object->getMeta(), 'json', $context);
            }
            if ($object->isInitialized('data') && null !== $object->getData()) {
                $values = [];
                foreach ($object->getData() as $value) {
                    $values_1 = [];
                    foreach ($value as $key => $value_1) {
                        $values_1[$key] = $value_1;
                    }
                    $values[] = $values_1;
                }
                $data['data'] = $values;
            }
            foreach ($object as $key_1 => $value_2) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $data[$key_1] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\WriteToOutputFileInput::class => false];
        }
    }
}
