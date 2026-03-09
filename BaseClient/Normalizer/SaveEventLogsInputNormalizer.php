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
    class SaveEventLogsInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] !== null) {
                $object->setAdditionalUserInfo($this->denormalizer->denormalize($data['additional_user_info'], \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class, 'json', $context));
                unset($data['additional_user_info']);
            } elseif (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] === null) {
                $object->setAdditionalUserInfo(null);
            }
            if (\array_key_exists('events', $data) && $data['events'] !== null) {
                $values = [];
                foreach ($data['events'] as $value) {
                    $values[] = $this->denormalizer->denormalize($value, \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class, 'json', $context);
                }
                $object->setEvents($values);
                unset($data['events']);
            } elseif (\array_key_exists('events', $data) && $data['events'] === null) {
                $object->setEvents(null);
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
            if ($object->isInitialized('additionalUserInfo') && null !== $object->getAdditionalUserInfo()) {
                $data['additional_user_info'] = $this->normalizer->normalize($object->getAdditionalUserInfo(), 'json', $context);
            }
            if ($object->isInitialized('events') && null !== $object->getEvents()) {
                $values = [];
                foreach ($object->getEvents() as $value) {
                    $values[] = $this->normalizer->normalize($value, 'json', $context);
                }
                $data['events'] = $values;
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
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => false];
        }
    }
} else {
    class SaveEventLogsInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class;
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
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] !== null) {
                $object->setAdditionalUserInfo($this->denormalizer->denormalize($data['additional_user_info'], \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputAdditionalUserInfo::class, 'json', $context));
                unset($data['additional_user_info']);
            } elseif (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] === null) {
                $object->setAdditionalUserInfo(null);
            }
            if (\array_key_exists('events', $data) && $data['events'] !== null) {
                $values = [];
                foreach ($data['events'] as $value) {
                    $values[] = $this->denormalizer->denormalize($value, \Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInputEventsItem::class, 'json', $context);
                }
                $object->setEvents($values);
                unset($data['events']);
            } elseif (\array_key_exists('events', $data) && $data['events'] === null) {
                $object->setEvents(null);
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
            if ($object->isInitialized('additionalUserInfo') && null !== $object->getAdditionalUserInfo()) {
                $data['additional_user_info'] = $this->normalizer->normalize($object->getAdditionalUserInfo(), 'json', $context);
            }
            if ($object->isInitialized('events') && null !== $object->getEvents()) {
                $values = [];
                foreach ($object->getEvents() as $value) {
                    $values[] = $this->normalizer->normalize($value, 'json', $context);
                }
                $data['events'] = $values;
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
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\SaveEventLogsInput::class => false];
        }
    }
}
