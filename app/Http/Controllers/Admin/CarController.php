<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Car\Car;
use Illuminate\Http\Request;
use App\http\Requests\Admin\CarStoreRequest;
use App\http\Requests\Admin\CarUpdateRequest;
class CarController extends Controller
{
    public function index()
    {
        $cars = Car::latest()->get();

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }
    public function store(CarStoreRequest $request)
    {
        if($request->validated()){
            $gambar = $request->file('gambar')->store('assets/car', 'public');
            $slug = Str::slug($request->nama_mobil, '-');
            Car::create($request->except('gambar') + ['gambar' => $gambar, 'slug' =>$slug]);
        }
        return redirect() ->route('admin.cars.index')->with([
            'message' => 'data sukses dibuat',
            'alert-type' => 'success'
        ]);
    }
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarUpdateRequest $request, Car $car)
{
    // Validasi request menggunakan CarUpdateRequest
    $validatedData = $request->validated();

    // Update slug dengan menggunakan nama mobil yang telah di-slug
    $slug = Str::slug($validatedData['nama_mobil'], '-');
    $validatedData['slug'] = $slug;

    // Lakukan update data mobil
    $car->update($validatedData);

    // Redirect dengan pesan sukses
    return redirect()->route('cars.index')->with([
        'message' => 'Data mobil berhasil diupdate.',
        'alert-type' => 'info'
    ]);
}


    public function updateData(Request $request,$carId)
{
    $request->validate([
        'nama_mobil' => 'required|string|max:255',
        'harga_sewa' => 'required|numeric',
        'bahan_bakar' => 'required|string|max:255',
        'jumlah_kursi' => 'required|numeric',
        'transmisi' => 'required|string',
        'status' => 'required|string',
        'deskripsi' => 'nullable|string',
        'p3k' => 'required|boolean',
        'audio' => 'required|boolean',
        'charger' => 'required|boolean',
        'ac' => 'required|boolean',
    ]);

    $car = Car::findOrFail($carId);

    $car->update($request->all());

    return redirect()->route('admin.cars.edit', ['id' => $carId])->with('success', 'Data mobil berhasil diperbarui.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        if($car->gambar){
            unlink('storage/'. $car->gambar);
        }
        $car->delete();

        return redirect()->back()->with([
            'message' => 'Data berhasil dihapus',
            'alert_type' => 'danger'
        ]);
    }

    public function updateImage(Request $request,$carId)
    {
        $request->validate([
            'gambar' => 'required|image'
        ]);
        $car = Car::findOrFail($carId);
        if($request->gambar){
            unlink('storage/'. $car->gambar);
            $gambar = $request->file('gambar')->store('assets/car', 'public');

            $car->update(['gambar' => $gambar]);
        }
        return redirect()->back()->with([
            'message' => 'gambar berhasil diedit',
            'alert-type' => 'info'
        ]);
    }

}
