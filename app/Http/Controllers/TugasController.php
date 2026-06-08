<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        // $semuaTugas = Tugas::orderBy('due_date', 'asc')->get();

        $semuaTugas = Tugas::all();
        return view('tugas.index', compact('semuaTugas'));
    }

    public function create()
    {
        return view("tugas.create");
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'nama_tugas' => 'required|string|max:50',
            'due_date'   => 'required|date',
            'nama_kelas' => 'required|string|max:100',
            'reference'  => 'nullable|url',
            'notes'      => 'nullable|string',
        ]);

        Tugas::create($validated);
        return redirect()->route('tugas.index');
    }

    // Fungsi untuk memanggil halaman Edit dan mengirimkan data tugas yang dipilih
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('tugas.edit', compact('tugas'));
    }

    // Fungsi untuk menyimpan perubahan ke database
    public function update(Request $request, $id)
    {
        // 1. Validasi data yang masuk
        $request->validate([
            'nama_tugas' => 'required|string|max:255',
            'nama_kelas' => 'required|string|max:255',
            'due_date'   => 'required|date',
            'reference'  => 'nullable|string',
            'notes'      => 'nullable|string',
        ]);

        // 2. Cari data berdasarkan ID
        $tugas = Tugas::findOrFail($id);

        // 3. Update data
        $tugas->nama_tugas = $request->nama_tugas;
        $tugas->nama_kelas = $request->nama_kelas;
        $tugas->due_date = $request->due_date;
        $tugas->reference = $request->reference;
        $tugas->notes = $request->notes;

        // Cek apakah checkbox status dicentang (true) atau tidak (false)
        $tugas->status = $request->has('status') ? true : false;

        // 4. Simpan ke database
        $tugas->save();

        // 5. Kembalikan ke halaman awal dengan pesan sukses
        return redirect()->route('tugas.index')->with('success', 'Data tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->delete();

        return redirect()->route('tugas.index')->with('success', 'Data tugas berhasil dihapus.');
    }

    public function show($id)
    {
        return "ini halaman dengan id ke $id";
    }
}
