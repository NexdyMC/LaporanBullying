<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class PenggunaController extends Controller
{
    public function index(): Response
    {
        return response('Kelola Pengguna Admin (view belum dibuat)', 200);
    }
}
