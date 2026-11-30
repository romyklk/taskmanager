<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\TaskModel;
use function App\Helpers\render;

class TaskController {
    private TaskModel $taskModel;

    public function __construct() {
        $this->taskModel = new TaskModel();
    }

    public function index() {
        $tasks = $this->taskModel->findAll();
        
        render('Tasks/index', ['tasks' => $tasks]);
    }

}