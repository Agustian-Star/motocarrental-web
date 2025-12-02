<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\Motors\Motors;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\MotorsStoreRequest;
use App\Http\Requests\Admin\MotorsUpdateRequest;

class MotorsController extends Controller
{
    public function index()
    {
        $motors = Motors::latest()->get();
        return view('admin.motors.index', compact('motors'));
    }

    public function create()
    {
        return view('admin.motors.create');
    }

    public function store(MotorsStoreRequest $request)
    {
        $validatedData = $request->validated();

        $gambar = $request->file('gambar')->store('assets/motors', 'public');
        $slug = Str::slug($validatedData['nama_motor'], '-');

        Motors::create([
            'nama_motor' => $validatedData['nama_motor'],
            'harga_sewa' => $validatedData['harga_sewa'],
            'bahan_bakar' => $validatedData['bahan_bakar'],
            'transmisi' => $validatedData['transmisi'],
            'status' => $validatedData['status'],
            'deskripsi' => $validatedData['deskripsi'],
            'gambar' => $gambar,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.motors.index')->with([
            'message' => 'Data sukses dibuat',
            'alert-type' => 'success'
        ]);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Motors $motors)
    {
        return view('admin.motors.edit', compact('motors'));
    }

    public function update(MotorsUpdateRequest $request, Motors $motors)
    {
        $validatedData = $request->validated();
        $slug = Str::slug($validatedData['nama_motor'], '-');

        $motors->update([
            'nama_motor' => $validatedData['nama_motor'],
            'harga_sewa' => $validatedData['harga_sewa'],
            'bahan_bakar' => $validatedData['bahan_bakar'],
            'transmisi' => $validatedData['transmisi'],
            'status' => $validatedData['status'],
            'deskripsi' => $validatedData['deskripsi'],
            'slug' => $slug,
        ]);

        return redirect()->route('admin.motors.index')->with([
            'message' => 'Data berhasil diedit',
            'alert-type' => 'info'
        ]);
    }

    public function destroy(Motors $motors)
    {
        if ($motors->gambar && file_exists('storage/' . $motors->gambar)) {
            unlink('storage/' . $motors->gambar);
        }
        $motors->delete();

        return redirect()->back()->with([
            'message' => 'Data berhasil dihapus',
            'alert_type' => 'danger'
        ]);
    }

    public function updateData(Request $request, $motorId)
    {
        $validatedData = $request->validate([
            'nama_motor' => 'required|string|max:255',
            'harga_sewa' => 'required|numeric',
            'bahan_bakar' => 'required|string|max:255',
            'transmisi' => 'required|in:manual,otomatis',
            'status' => 'required|in:tersedia,tidak tersedia',
            'deskripsi' => 'nullable|string',
        ]);

        $motor = Motors::findOrFail($motorId);

        $motor->update($validatedData);

        return redirect()->route('admin.motors.edit', ['motors' => $motor])->with('success', 'Data motor berhasil diperbarui.');
    }

    public function updateImage(Request $request, $motorId)
    {
        $request->validate([
            'gambar' => 'required|image'
        ]);

        $motor = Motors::findOrFail($motorId);

        if ($request->hasFile('gambar')) {
            if ($motor->gambar && file_exists('storage/' . $motor->gambar)) {
                unlink('storage/' . $motor->gambar);
            }

            $gambar = $request->file('gambar')->store('assets/motor', 'public');
            $motor->update(['gambar' => $gambar]);
        }

        return redirect()->back()->with([
            'message' => 'Gambar berhasil diedit',
            'alert-type' => 'info'
        ]);
    }
}
