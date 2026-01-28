<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LayoutController extends Controller
{

    /**
     * Show the vertical (sidebar) layout.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function vertical()
    {
        return view('admin.layouts.vertical');
    }

    /**
     * Show the top (horizontal) layout [common layout for saas applications].
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function horizontal()
    {
        return view('admin.layouts.horizontal');
    }

    /**
     * Show the compact layout.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function compact()
    {
        return view('admin.layouts.compact');
    }
}
