<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['user', 'detail.poster'])
            ->latest()
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanan'));
    }
}
