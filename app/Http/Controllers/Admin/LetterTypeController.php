<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LetterTypeController extends Controller
{
    public function index()
    {
        $letterTypes = LetterType::orderBy('name')->get();
        
        return view('admin.letter-types.index', compact('letterTypes'));
    }

    public function create()
    {
        return view('admin.letter-types.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:10|unique:letter_types',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'processing_days' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        LetterType::create($request->all());

        return redirect()->route('admin.letter-types.index')
            ->with('success', 'Jenis surat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $letterType = LetterType::findOrFail($id);
        
        return view('admin.letter-types.edit', compact('letterType'));
    }

    public function update(Request $request, $id)
    {
        $letterType = LetterType::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:10|unique:letter_types,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'processing_days' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $letterType->update($request->all());

        return redirect()->route('admin.letter-types.index')
            ->with('success', 'Jenis surat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $letterType = LetterType::findOrFail($id);
        $letterType->delete();

        return redirect()->route('admin.letter-types.index')
            ->with('success', 'Jenis surat berhasil dihapus!');
    }
}