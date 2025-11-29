<?php

namespace App\Http\Controllers;
use App\Models\Dokumen;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $dokumen = Dokumen::orderBy('created_at', 'desc')->get();

        return view('dashboard.index', compact('dokumen'));
    }
}
