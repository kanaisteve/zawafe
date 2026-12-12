<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TodoController extends Controller
{

    /**
     * Show project management task-kanban.
     */
    public function tasks()
    {
        return view('admin.apps.todo.tasks');
    }
}
