<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        //dashboard admin
        if (auth()->user()->role == 'admin') {

            $total = Aspiration::count();
            $menunggu = Aspiration::where('status', 'menunggu')->count();
            $diproses = Aspiration::where('status', 'diproses')->count();
            $selesai = Aspiration::where('status', 'selesai')->count();

            return view('admin.dashboard', compact(
                'total',
                'menunggu',
                'diproses',
                'selesai'
            ));
        }

        //dashboard student
        $total = Aspiration::all()->count();
        $diproses = Aspiration::all()->where('status', 'diproses')->count();
        $selesai = Aspiration::all()->where('status', 'selesai')->count();

        return view('student.dashboard', compact(
            'total',
            'diproses',
            'selesai'
        ));
    }
}
