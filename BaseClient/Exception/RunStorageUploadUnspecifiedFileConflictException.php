<?php

namespace Productsup\CDE\ContainerApi\BaseClient\Exception;

class RunStorageUploadUnspecifiedFileConflictException extends ConflictException
{
    /**
     * @var \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse409
     */
    private $runStorageUnspecifiedFilenamePutResponse409;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse409 $runStorageUnspecifiedFilenamePutResponse409, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Conflict');
        $this->runStorageUnspecifiedFilenamePutResponse409 = $runStorageUnspecifiedFilenamePutResponse409;
        $this->response = $response;
    }
    public function getRunStorageUnspecifiedFilenamePutResponse409(): \Productsup\CDE\ContainerApi\BaseClient\Model\RunStorageUnspecifiedFilenamePutResponse409
    {
        return $this->runStorageUnspecifiedFilenamePutResponse409;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}
