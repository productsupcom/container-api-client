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

class ActivityEventLogsPostResponse400ErrorsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] !== null) {
            $object->setAdditionalUserInfo($data['additional_user_info']);
            unset($data['additional_user_info']);
        } elseif (\array_key_exists('additional_user_info', $data) && $data['additional_user_info'] === null) {
            $object->setAdditionalUserInfo(null);
        }
        if (\array_key_exists('events', $data) && $data['events'] !== null) {
            $object->setEvents($data['events']);
            unset($data['events']);
        } elseif (\array_key_exists('events', $data) && $data['events'] === null) {
            $object->setEvents(null);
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
        if ($data->isInitialized('additionalUserInfo') && null !== $data->getAdditionalUserInfo()) {
            $dataArray['additional_user_info'] = $data->getAdditionalUserInfo();
        }
        if ($data->isInitialized('events') && null !== $data->getEvents()) {
            $dataArray['events'] = $data->getEvents();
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
        return [\Productsup\CDE\ContainerApi\BaseClient\Model\ActivityEventLogsPostResponse400Errors::class => false];
    }
}
