<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    private static $instance;

    private function __construct() {}

    public static function getInstance(): TaskService
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getAll()
    {
        return Task::all();
    }

    public function store(array $data)
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data)
    {
        return $task->update($data);
    }

    public function delete(Task $task)
    {
        return $task->delete();
    }
}
