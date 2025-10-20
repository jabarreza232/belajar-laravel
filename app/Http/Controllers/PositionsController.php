<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
class PositionsController extends Controller
{
    public function index()
    {
        $positions = Position::all();
        return view('backend.positions.index', compact('positions'));
    }
    public function create()
    {
        return view('backend.positions.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric',
        ]);
        Position::create($request->all());

        return redirect()->route('position')->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return redirect()->route('position')->with('success', 'Data jabatan berhasil dihapus');
    }
}
