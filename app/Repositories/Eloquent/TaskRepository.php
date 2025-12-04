<?php


namespace App\Repositories\Eloquent;


use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class TaskRepository implements TaskRepositoryInterface
{
    protected $model;
public function __construct(Task $model)
{
    $this->model = $model;
}
public function paginate(int $perPage = 15): LengthAwarePaginator
{
return $this->model->with('user')->paginate($perPage);
}
public function find(int $id)
{
return $this->model->with('user')->findOrFail($id);
}
public function create(array $data)
{
return $this->model->create($data);
}
public function update(int $id, array $data): bool
{
$task = $this->model->findOrFail($id);
return $task->update($data);
}
public function delete(int $id): bool
{
$task = $this->model->findOrFail($id);
return $task->delete();
}
}