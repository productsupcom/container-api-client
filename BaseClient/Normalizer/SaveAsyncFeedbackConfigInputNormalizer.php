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
    class SaveAsyncFeedbackConfigInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('connector-config', $data) && $data['connector-config'] !== null) {
                $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($data['connector-config'] as $key => $value) {
                    $values[$key] = $value;
                }
                $object->setConnectorConfig($values);
                unset($data['connector-config']);
            } elseif (\array_key_exists('connector-config', $data) && $data['connector-config'] === null) {
                $object->setConnectorConfig(null);
            }
            if (\array_key_exists('service-config', $data) && $data['service-config'] !== null) {
                $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($data['service-config'] as $key_1 => $value_1) {
                    $values_1[$key_1] = $value_1;
                }
                $object->setServiceConfig($values_1);
                unset($data['service-config']);
            } elseif (\array_key_exists('service-config', $data) && $data['service-config'] === null) {
                $object->setServiceConfig(null);
            }
            foreach ($data as $key_2 => $value_2) {
                if (preg_match('/.*/', (string) $key_2)) {
                    $object[$key_2] = $value_2;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            $values = [];
            foreach ($object->getConnectorConfig() as $key => $value) {
                $values[$key] = $value;
            }
            $data['connector-config'] = $values;
            if ($object->isInitialized('serviceConfig') && null !== $object->getServiceConfig()) {
                $values_1 = [];
                foreach ($object->getServiceConfig() as $key_1 => $value_1) {
                    $values_1[$key_1] = $value_1;
                }
                $data['service-config'] = $values_1;
            }
            foreach ($object as $key_2 => $value_2) {
                if (preg_match('/.*/', (string) $key_2)) {
                    $data[$key_2] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => false];
        }
    }
} else {
    class SaveAsyncFeedbackConfigInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class;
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
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('connector-config', $data) && $data['connector-config'] !== null) {
                $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($data['connector-config'] as $key => $value) {
                    $values[$key] = $value;
                }
                $object->setConnectorConfig($values);
                unset($data['connector-config']);
            } elseif (\array_key_exists('connector-config', $data) && $data['connector-config'] === null) {
                $object->setConnectorConfig(null);
            }
            if (\array_key_exists('service-config', $data) && $data['service-config'] !== null) {
                $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($data['service-config'] as $key_1 => $value_1) {
                    $values_1[$key_1] = $value_1;
                }
                $object->setServiceConfig($values_1);
                unset($data['service-config']);
            } elseif (\array_key_exists('service-config', $data) && $data['service-config'] === null) {
                $object->setServiceConfig(null);
            }
            foreach ($data as $key_2 => $value_2) {
                if (preg_match('/.*/', (string) $key_2)) {
                    $object[$key_2] = $value_2;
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
            $values = [];
            foreach ($object->getConnectorConfig() as $key => $value) {
                $values[$key] = $value;
            }
            $data['connector-config'] = $values;
            if ($object->isInitialized('serviceConfig') && null !== $object->getServiceConfig()) {
                $values_1 = [];
                foreach ($object->getServiceConfig() as $key_1 => $value_1) {
                    $values_1[$key_1] = $value_1;
                }
                $data['service-config'] = $values_1;
            }
            foreach ($object as $key_2 => $value_2) {
                if (preg_match('/.*/', (string) $key_2)) {
                    $data[$key_2] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\SaveAsyncFeedbackConfigInput::class => false];
        }
    }
}
