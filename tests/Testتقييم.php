<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TaqyeemController;
use App\Repository\TaqyeemRepository;
use App\Entity\Taqyeem;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class TestTaqyeem extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(TaqyeemRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new TaqyeemController($this->repository, $this->entityManager);
    }

    public function testGetTaqyeem(): void
    {
        $id = 1;
        $expectedTaqyeem = new Taqyeem();
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedTaqyeem);

        $response = $this->controller->getTaqyeem($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedTaqyeem, $response->getContent());
    }

    public function testGetTaqyeemNotFound(): void
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->getTaqyeem($id);
    }

    public function testPostTaqyeem(): void
    {
        $data = ['name' => 'Test Taqyeem'];
        $expectedTaqyeem = new Taqyeem();
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedTaqyeem);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($expectedTaqyeem);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(true);

        $response = $this->controller->postTaqyeem($data);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedTaqyeem, $response->getContent());
    }

    public function testPutTaqyeem(): void
    {
        $id = 1;
        $data = ['name' => 'Updated Taqyeem'];
        $expectedTaqyeem = new Taqyeem();
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedTaqyeem);
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($expectedTaqyeem);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(true);

        $response = $this->controller->putTaqyeem($id, $data);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedTaqyeem, $response->getContent());
    }

    public function testPutTaqyeemNotFound(): void
    {
        $id = 1;
        $data = ['name' => 'Updated Taqyeem'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->putTaqyeem($id, $data);
    }

    public function testDeleteTaqyeem(): void
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn(true);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(true);

        $response = $this->controller->deleteTaqyeem($id);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteTaqyeemNotFound(): void
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn(false);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->deleteTaqyeem($id);
    }
}