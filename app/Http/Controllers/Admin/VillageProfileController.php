<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VillageProfileController extends Controller
{
    public function edit()
    {
        $profile = VillageProfile::firstOrCreate([]);
        
        return view('admin.village-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = VillageProfile::first();

        $validator = Validator::make($request->all(), [
            'village_name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:5',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email',
            'address' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'description' => 'nullable|string',
            'village_head_name' => 'nullable|string|max:255',
            'village_head_nip' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }

            $data['logo'] = $request->file('logo')->store('village', 'public');
        }

        $profile->update($data);

        return redirect()->back()
            ->with('success', 'Profil desa berhasil diperbarui!');
    }
}
