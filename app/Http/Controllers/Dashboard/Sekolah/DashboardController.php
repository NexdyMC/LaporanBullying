<?php

namespace App\Http\Controllers\Dashboard\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return response('Dashboard Kepala Sekolah (view belum dibuat)', 200);
    }
}
