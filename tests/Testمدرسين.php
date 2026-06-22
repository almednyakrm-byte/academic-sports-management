<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MadrasatController;
use App\Repository\MadrasatRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestMadrasatController extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(MadrasatRepository::class);
        $this->controller = new MadrasatController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $data = ['name' => 'Test Madrasat'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $data = ['name' => 'Test Madrasat'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, $data)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->update(1, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// MadrasatController.php
namespace App\Controller;

use App\Repository\MadrasatRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class MadrasatController
{
    private $repository;

    public function __construct(MadrasatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return new JsonResponse(['data' => $data]);
    }

    public function getOne($id)
    {
        $data = $this->repository->find($id);
        return new JsonResponse(['data' => $data]);
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $data = $this->repository->create($data);
        return new JsonResponse(['data' => $data]);
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $data = $this->repository->update($id, $data);
        return new JsonResponse(['data' => $data]);
    }

    public function delete($id)
    {
        $data = $this->repository->delete($id);
        return new JsonResponse(['data' => $data]);
    }
}