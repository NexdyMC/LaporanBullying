<?php

namespace App\Http\Controllers\Dashboard\Guru\Wali;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class SiswaController extends Controller
{
    public function index(): Response
    {
        return response('Daftar Siswa Wali Kelas (view belum dibuat)', 200);
    }
}
