<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MلاحظاتController;
use App\Repository\MلاحظاتRepository;
use App\Entity\Mلاحظات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testملاحظات extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MلاحظاتRepository::class);
        $this->controller = new ملاحظاتController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response->getContent()->json());
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = ['data' => new ملاحظات()];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getOne($id);
        $this->assertEquals($expectedResponse, $response->getContent()->json());
    }

    public function testCreate()
    {
        $data = ['name' => 'Test Note'];
        $expectedResponse = ['data' => new ملاحظات()];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse['data']);

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response->getContent()->json());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'Updated Test Note'];
        $expectedResponse = ['data' => new ملاحظات()];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($expectedResponse['data']);

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->update($id, $request);
        $this->assertEquals($expectedResponse, $response->getContent()->json());
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = ['message' => 'Note deleted successfully'];
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response->getContent()->json());
    }
}