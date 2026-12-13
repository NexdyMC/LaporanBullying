<?php

namespace App\Http\Controllers\Dashboard\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    public function index(): Response
    {
        return response('Rekap Laporan Kepala Sekolah (view belum dibuat)', 200);
    }
}
