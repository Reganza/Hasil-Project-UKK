<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Http\Request;
use Termwind\Components\Dd;

class AspirationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $data = Aspiration::all();
        return view('student.aspirations.index', compact('data'));
    }

    public function create() {
        $categories = Category::all();
        // dd($categories);
        return view('student.aspirations.create', compact('categories'));
    }

    public function store(Request $request) 
    {
        // dd($request->all());
        $request->validate([
            'nis'=> 'required',
            'id_category' => 'required',
            'lokasi'=> 'required',
            'ket'=> 'required',
        ], [
            'nis.required'=> 'Nis wajib diisi',
            'id_category.required'=> 'Belum memilih Kategori',
            'lokasi.required'=> 'Lokasi wajib diisi',
            'ket.required'=> 'Keterangan wajib diisi',
        ]);

        // dd($request->all());

        $aspirasi = Aspiration::create($request->all());

        return redirect()->route('student.index')->with('success', 'Aspirasi berhasil dikirim. No Ref: ASP-' .$aspirasi->is);
    }
}
