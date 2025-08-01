<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
class DashboardController extends Controller
{
    public function index()
    {
        $kas = Kas::select('jenis','jumlah')->get();
        
        $totalSaldo = 0;
        foreach ($kas as $result) {
            if ($result->jenis === 'Masuk') {
                $totalSaldo += $result->jumlah;
            } elseif ($result->jenis === 'Keluar') {
                $totalSaldo -= $result->jumlah;
            }
        }
        return view('dashboard',compact('totalSaldo'));
    }
}
