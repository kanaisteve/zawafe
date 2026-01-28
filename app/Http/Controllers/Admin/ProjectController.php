<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.projects.index');
    }

    /**
     * Display a grid of the resource.
     */
    public function grid()
    {
        return view('admin.projects.grid');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display projects overview.
     */
    public function overview()
    {
        return view('admin.projects.overview');
    }

    /**
     * Display task overview.
     */
    public function tasks()
    {
        return view('admin.projects.tasks');
    }

    /**
     * Display task kanban.
     */
    public function tasks_kanban()
    {
        return view('admin.projects.tasks_kanban');
    }

    /**
     * Display budget overview.
     */
    public function budget()
    {
        return view('admin.projects.budget');
    }

    /**
     * Display listing of all project files.
     */
    public function files()
    {
        return view('admin.projects.files');
    }

    /**
     * Display listing of all team members.
     */
    public function team()
    {
        return view('admin.projects.team');
    }

    /**
     * Display project summary.
     */
    public function summary()
    {
        return view('admin.projects.summary');
    }
}
