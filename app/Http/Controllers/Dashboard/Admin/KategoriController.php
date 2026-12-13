<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class KategoriController extends Controller
{
    public function index(): Response
    {
        return response('Kelola Kategori Admin (view belum dibuat)', 200);
    }
}
