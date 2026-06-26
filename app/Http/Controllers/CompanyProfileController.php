<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    /**
     * Show the form for editing the company profile.
     */
    public function edit()
    {
        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'PT ALTO SENTOSA',
                'email' => 'sales@alto-sentosa.com',
                'phone' => '(021) - 5010 1875',
                'address' => 'Head Office & Workshop: Jalur Sutera Timur Kav 7A No. 3 / Kav 6B No.26, Alam Sutera, Tangerang',
                'about' => 'PT Alto Sentosa adalah perusahaan yang bergerak di bidang Repair dan Service...',
                'logo' => 'logo.png',
            ]
        );

        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Update the company profile.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'about' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'email.required' => 'Email perusahaan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'about.required' => 'Tentang kami wajib diisi.',
            'visi.required' => 'Visi perusahaan wajib diisi.',
            'misi.required' => 'Misi perusahaan wajib diisi.',
            'logo.image' => 'File harus berupa gambar.',
            'logo.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'logo.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $profile = CompanyProfile::find(1);

        $data = $request->only(['name', 'email', 'phone', 'address', 'about', 'visi', 'misi']);

        if ($request->hasFile('logo')) {
            // Delete old logo if it exists in storage
            if ($profile->logo && $profile->logo !== 'logo.png') {
                Storage::disk('public')->delete('images/' . $profile->logo);
            }

            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');
            $data['logo'] = $filename;
        }

        $profile->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
