<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class KelasController extends Controller
{
    public function index(): Response
    {
        return response('Kelola Kelas Admin (view belum dibuat)', 200);
    }
}
