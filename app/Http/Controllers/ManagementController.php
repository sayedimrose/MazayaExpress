<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Management\ManagementOrderController;
use Illuminate\Http\Request;

class ManagementController extends Controller
{
    public function index(Request $request)
    {
        $data = app(ManagementOrderController::class)->dashboardData($request);

        return view('management.dashboard', $data);
    }
}
