<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Services\TaskService;
use Log;

class TaskController extends Controller
{
    protected $service;

    public function __construct()
    {
        $this->service = TaskService::getInstance();
    }

    public function index()
    {
        Log::info('TaskController ::::::: index called');
        return view('tasks.index');
    }

    public function fetch()
    {
        Log::info('TaskController :::::: fetch called'.json_encode($this->service->getAll()));
        return response()->json($this->service->getAll());
    }

    public function store(Request $request)
    {
        Log::info('TaskController :::input::: store called'.json_encode($request->all()));
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $task = $this->service->store($data);
        Log::info('TaskController :::output::: store called'.json_encode($task));
        return response()->json(['success' => true, 'task' => $task]);
    }

    public function update(Request $request, Task $task)
    {
        Log::info('TaskController :::input::: update request :: '.json_encode($request->all()));
        Log::info('TaskController :::input::: update task :: '.json_encode($task));

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $update = $this->service->update($task, $data);
        Log::info('TaskController :::output::: update called'.json_encode($update));
        return response()->json(['success' => true]);
    }

    public function destroy(Task $task)
    {
        Log::info('TaskController :::input::: destroy request :: '.json_encode($task));
        $destroy = $this->service->delete($task);
        Log::info('TaskController :::output::: destroy request :: '.json_encode($destroy));
        return response()->json(['success' => true]);
    }
}

?>