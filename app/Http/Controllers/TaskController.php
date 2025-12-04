<?php


namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskServices;
use Illuminate\Http\Request;


class TaskController extends Controller
{
protected $service;


public function __construct(TaskServices $service)
{
$this->service = $service;
}

// public function index(Request $request)
// {
//     $perPage = $request->get('per_page', 15);
//     $tasks = $this->service->list($perPage);
//     return TaskResource::collection($tasks);
// }


public function store(StoreTaskRequest $request)
{
$data = $request->validated();
$data['user_id'] = $request->user()->id;
$task = $this->service->create($data);
return new TaskResource($task);
}


public function show($id)
{
$task = $this->service->get($id);
return new TaskResource($task);
}


public function update(UpdateTaskRequest $request, $id)
{
$this->service->update($id, $request->validated());
return response()->json(['message' => 'Updated']);
}


public function destroy($id)
{
$this->service->delete($id);
return response()->json(['message' => 'Deleted']);
}
}