<?php

namespace App\Helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogHelper
{
    public static function record($aktivitas)
    {
        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => $aktivitas,
            'tanggal_aktivitas' => now(),
        ]);
    }
}
