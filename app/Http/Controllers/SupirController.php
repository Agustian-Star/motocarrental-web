<?php

namespace App\Http\Controllers;

use App\Models\Supir;
use Illuminate\Http\Request;

class SupirController extends Controller
{
    public function index()
    {
        $supirs = Supir::all();
        return view('supir.index', compact('supirs'));
    }

    public function create()
    {
        return view('supirs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            // Tambahkan validasi sesuai kebutuhan
        ]);

        Supir::create($request->all());

        return redirect()->route('supirs.index')
            ->with('success', 'Supir created successfully.');
    }

    public function show(Supir $supir)
    {
        return view('supirs.show', compact('supir'));
    }

    public function edit(Supir $supir)
    {
        return view('supirs.edit', compact('supir'));
    }

    public function update(Request $request, Supir $supir)
    {
        $request->validate([
            'nama' => 'required',
            // Tambahkan validasi sesuai kebutuhan
        ]);

        $supir->update($request->all());

        return redirect()->route('supirs.index')
            ->with('success', 'Supir updated successfully');
    }

    public function destroy(Supir $supir)
    {
        $supir->delete();

        return redirect()->route('supirs.index')
            ->with('success', 'Supir deleted successfully');
    }
}
