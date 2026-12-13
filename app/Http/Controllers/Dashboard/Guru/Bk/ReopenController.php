<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class ReopenController extends Controller
{
    public function index(): Response
    {
        return response('Daftar Kasus Reopen Guru BK (view belum dibuat)', 200);
    }
}
