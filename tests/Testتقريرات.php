<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ReportController;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testتقريرات extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->controller = new ReportController($this->pdo);
    }

    public function testGetReports()
    {
        $expectedResponse = ['reports' => []];
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM reports')
            ->willReturn($this->createMock(PDOStatement::class));
        $response = $this->controller->getReports();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateReport()
    {
        $reportData = ['title' => 'Test Report', 'description' => 'This is a test report'];
        $expectedResponse = ['message' => 'Report created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO reports (title, description) VALUES (:title, :description)')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($reportData);
        $response = $this->controller->createReport($reportData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateReport()
    {
        $reportId = 1;
        $reportData = ['title' => 'Updated Report', 'description' => 'This is an updated report'];
        $expectedResponse = ['message' => 'Report updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE reports SET title = :title, description = :description WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($reportData);
        $response = $this->controller->updateReport($reportId, $reportData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteReport()
    {
        $reportId = 1;
        $expectedResponse = ['message' => 'Report deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM reports WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $reportId]);
        $response = $this->controller->deleteReport($reportId);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the following scenarios:

1. `testGetReports`: Tests the `getReports` method by mocking a PDO query that returns an empty array.
2. `testCreateReport`: Tests the `createReport` method by mocking a PDO prepare and execute statement that inserts a new report.
3. `testUpdateReport`: Tests the `updateReport` method by mocking a PDO prepare and execute statement that updates an existing report.
4. `testDeleteReport`: Tests the `deleteReport` method by mocking a PDO prepare and execute statement that deletes a report.

Note that this is a basic example and you may need to modify it to fit your specific use case. Additionally, you will need to implement the `ReportController` class and the `تقريرات` module to make this test file functional.