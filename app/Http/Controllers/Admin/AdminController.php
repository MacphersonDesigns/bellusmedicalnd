<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {

        $pageData = (object)[
            'pageTabTitle' => 'Admin Dashboard',
            'pageName' => 'Dashboard Overview',
            'showTableInfo' => false,
        ];

        return view('admin.dashboard.dashboard-2', [
            'pageData' => $pageData,
        ]);
    }
}
