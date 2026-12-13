<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return response('Dashboard Admin (view belum dibuat)', 200);
    }
}
