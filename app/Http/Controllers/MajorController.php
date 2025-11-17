<?php

namespace App\Http\Controllers;

use App\Models\major;
use Illuminate\Http\Request;

class MajorController extends Controller
{

    public function index()
    {
        $majors = major::all();
        // metod first untuk mengambil satu data pertma-----------------------------------------------1
        // get() untuk mengambil banyak data
        // find untuk mengambil berdasarkan id
        // method latest() untuk mengurutkan data berdasarkan created_at terbaru 
        return view('majors.index', compact('majors'));
    }


    // function show()
    // public function show()
    // {
    //     $subject = Subject::find(4);
    //     dd($subject);
    //     return view('subjects.index', compact('subject'));
    // }

    // Form tambah data
    public function create()
    {
        return view('majors.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([

            'major_name' => 'required|string|max:255',
        ]);

        major::create([
            'major_name' => $request->major_name,
        ]);

        return redirect()->route('majors.index')->with('success', 'data berhasil ditambahkan');
    }

    // Form edit data
    public function edit($id)
    {
        $majors = major::findOrFail($id);
        return view('majors.edit', compact('majors'));
    }
    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'major_name' => 'required|string|max:20',
        ]);

        $majors = major::findOrFail($id);
        $majors->update([
            'major_name' => $request->major_name,
        ]);

        return redirect()->route('majors.index')->with('success', 'data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $majors = major::findOrFail($id);
        $majors->delete();

        return redirect()->route('majors.index')->with('success', 'data berhasil dihapus');
    }
}
