<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $req)
    {
        $query = Aspiration::with('category', 'student');

        if ($req->tanggal) {
            $query->whereDate('created_at', $req->tanggal);
        }

        if ($req->bulan) {
            $query->whereMonth('created_at', $req->bulan);
        }

        if ($req->kategori) {
            $query->where('id_category', $req->kategori);
        }

        $data = $query->latest()->get();
        return view('admin.aspirations.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ket_kategori' => 'required',
        ]);

        Category::create($request->all());
        return redirect()->route('dashboard.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Aspiration::findorFail($id);
        return view('admin.aspirations.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Aspiration::findorFail($id);
        return view('admin.aspirations.edit' , compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         Aspiration::find($id)->update([
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        return redirect()->route('admin.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
