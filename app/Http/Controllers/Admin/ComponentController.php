<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComponentController extends Controller
{

    /**
     * Display basic tables component.
     */
    public function basic_tables()
    {
        return view('admin.components.tables.basic');
    }

    /**
     * Display database table component.
     */
    public function datatables()
    {
        return view('admin.components.tables.datatables');
    }
}
