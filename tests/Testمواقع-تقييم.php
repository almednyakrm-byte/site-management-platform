<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;

class Testمواقعتقييم extends TestCase
{
    private $mockPDO;

    protected function setUp(): void
    {
        $this->mockPDO = $this->createMock(\PDO::class);
    }

    public function testGetAllمواقعتقييم()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $this->mockPDO->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مواقع_تقييم')
            ->willReturn($mockStatement);

        $mockStatement->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'مواقع تقييم 1'],
                ['id' => 2, 'name' => 'مواقع تقييم 2'],
            ]);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $controller = new مواقعتقييمController($this->mockPDO);
        $result = $controller->getAll($request, $response);

        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testGetمواقعتقييمById()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مواقع_تقييم WHERE id = :id')
            ->willReturn($mockStatement);

        $mockStatement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $mockStatement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $mockStatement->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'مواقع تقييم 1']);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $controller = new مواقعتقييمController($this->mockPDO);
        $result = $controller->getById($request, $response);

        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testCreateمواقعتقييم()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مواقع_تقييم (name) VALUES (:name)')
            ->willReturn($mockStatement);

        $mockStatement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مواقع تقييم 1');

        $mockStatement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'مواقع تقييم 1']);

        $response = $this->createMock(ResponseInterface::class);

        $controller = new مواقعتقييمController($this->mockPDO);
        $result = $controller->create($request, $response);

        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(201, $result->getStatusCode());
    }

    public function testUpdateمواقعتقييم()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مواقع_تقييم SET name = :name WHERE id = :id')
            ->willReturn($mockStatement);

        $mockStatement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $mockStatement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مواقع تقييم 1');

        $mockStatement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'مواقع تقييم 1']);

        $response = $this->createMock(ResponseInterface::class);

        $controller = new مواقعتقييمController($this->mockPDO);
        $result = $controller->update($request, $response);

        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testDeleteمواقعتقييم()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مواقع_تقييم WHERE id = :id')
            ->willReturn($mockStatement);

        $mockStatement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $mockStatement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $controller = new مواقعتقييمController($this->mockPDO);
        $result = $controller->delete($request, $response);

        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(204, $result->getStatusCode());
    }
}