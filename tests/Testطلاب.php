<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = Mockery::mock(طلابRepository::class);
        $this->controller = new طلابController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->shouldReceive('findAll')->andReturn([new طلاب()]);
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $student = new طلاب();
        $this->repository->shouldReceive('find')->with(1)->andReturn($student);
        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreate()
    {
        $student = new طلاب();
        $this->repository->shouldReceive('save')->with($student)->andReturn($student);
        $request = new Request([], [], ['student' => ['name' => 'John', 'email' => 'john@example.com']]);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $student = new طلاب();
        $this->repository->shouldReceive('find')->with(1)->andReturn($student);
        $this->repository->shouldReceive('save')->with($student)->andReturn($student);
        $request = new Request([], [], ['student' => ['name' => 'John', 'email' => 'john@example.com']]);
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $student = new طلاب();
        $this->repository->shouldReceive('find')->with(1)->andReturn($student);
        $this->repository->shouldReceive('remove')->with($student);
        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\طلابController.php

namespace App\Controller;

use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class طلابController
{
    private $repository;

    public function __construct(طلابRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        $students = $this->repository->findAll();
        return new Response(json_encode($students));
    }

    public function getOne($id)
    {
        $student = $this->repository->find($id);
        return new Response(json_encode($student));
    }

    public function create(Request $request)
    {
        $student = new طلاب();
        $student->setName($request->request->get('student')['name']);
        $student->setEmail($request->request->get('student')['email']);
        $this->repository->save($student);
        return new Response('', Response::HTTP_CREATED);
    }

    public function update($id, Request $request)
    {
        $student = $this->repository->find($id);
        $student->setName($request->request->get('student')['name']);
        $student->setEmail($request->request->get('student')['email']);
        $this->repository->save($student);
        return new Response('', Response::HTTP_OK);
    }

    public function delete($id)
    {
        $student = $this->repository->find($id);
        $this->repository->remove($student);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}