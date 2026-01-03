<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceHour;
use Illuminate\Http\Request;

class ServiceHourController extends Controller
{
    public function index()
    {
        $serviceHours = ServiceHour::all();
        
        return view('admin.service-hours.index', compact('serviceHours'));
    }

    public function update(Request $request, $id)
    {
        $serviceHour = ServiceHour::findOrFail($id);

        $request->validate([
            'is_open' => 'required|boolean',
            'open_time' => 'nullable|required_if:is_open,1',
            'close_time' => 'nullable|required_if:is_open,1',
        ]);

        $serviceHour->update([
            'is_open' => $request->is_open,
            'open_time' => $request->is_open ? $request->open_time : null,
            'close_time' => $request->is_open ? $request->close_time : null,
        ]);

        return redirect()->back()
            ->with('success', 'Jam layanan berhasil diperbarui!');
    }
}
