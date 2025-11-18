<?php

namespace App\Http\Controllers;

use App\DataTables\TasksDataTable;

class TaskController extends Controller
{
    public function index(TasksDataTable $dataTable)
    {
        return $dataTable->render('tasks.index');
    }
}
