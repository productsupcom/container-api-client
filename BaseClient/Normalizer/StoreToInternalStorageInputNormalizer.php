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
    class StoreToInternalStorageInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []): mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
            foreach ($data as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            if ($object->isInitialized('sourceFile') && null !== $object->getSourceFile()) {
                $data['source_file'] = $object->getSourceFile();
            }
            if ($object->isInitialized('remoteFile') && null !== $object->getRemoteFile()) {
                $data['remote_file'] = $object->getRemoteFile();
            }
            foreach ($object as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => false];
        }
    }
} else {
    class StoreToInternalStorageInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []): bool
        {
            return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []): bool
        {
            return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class;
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
            $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
            foreach ($data as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value;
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
            if ($object->isInitialized('sourceFile') && null !== $object->getSourceFile()) {
                $data['source_file'] = $object->getSourceFile();
            }
            if ($object->isInitialized('remoteFile') && null !== $object->getRemoteFile()) {
                $data['remote_file'] = $object->getRemoteFile();
            }
            foreach ($object as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null): array
        {
            return [\Productsup\CDE\ContainerApi\BaseClient\Model\StoreToInternalStorageInput::class => false];
        }
    }
}
