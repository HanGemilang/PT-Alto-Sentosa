<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class AdminServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Nama produk/layanan wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.required' => 'Gambar produk/layanan wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');
            $data['image'] = $filename;
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service in database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Nama produk/layanan wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $service = Service::findOrFail($id);
        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image if it exists in storage and is not a default seeded image
            $defaultImages = ['inverter.png', 'hmi.png', 'plc.png', 'servo.png', 'pcb.png'];
            if ($service->image && !in_array($service->image, $defaultImages)) {
                Storage::disk('public')->delete('images/' . $service->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');
            $data['image'] = $filename;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified service from database.
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        // Delete image from storage if it is not default
        $defaultImages = ['inverter.png', 'hmi.png', 'plc.png', 'servo.png', 'pcb.png'];
        if ($service->image && !in_array($service->image, $defaultImages)) {
            Storage::disk('public')->delete('images/' . $service->image);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil dihapus.');
    }
}
