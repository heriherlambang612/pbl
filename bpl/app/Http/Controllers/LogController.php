<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\logAktivitas;

class LogController extends Controller
{
    public function index()
    {
        $logs = logAktivitas::with('user')
            ->orderBy('tanggal_aktivitas', 'DESC')
            ->paginate(10);
        return view('log.index', compact('logs'));
    }
}
