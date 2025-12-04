<?php


namespace App\Services;


use App\Repositories\Contracts\TaskRepositoryInterface;


class TaskServices
{
protected $tasks;


public function __construct(TaskRepositoryInterface $tasks)
{
$this->tasks = $tasks;
}


public function list(int $perPage = 15)
{
return $this->tasks->paginate($perPage);
}


public function get(int $id)
{
return $this->tasks->find($id);
}


public function create(array $data)
{
return $this->tasks->create($data);
}


public function update(int $id, array $data)
{
return $this->tasks->update($id, $data);
}


public function delete(int $id)
{
return $this->tasks->delete($id);
}
}