<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::all();
        return view('shift.index', compact('shifts'));
    }

    public function create()
    {
        return view('shift.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_shift' => 'nullable|string|max:50',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
        ]);

        Shift::create($request->only(['nama_shift', 'jam_mulai', 'jam_selesai']));

        return redirect()->route('shift.index')->with('success', 'Shift berhasil ditambahkan.');
    }

    public function show(Shift $shift)
    {
        return view('shift.show', compact('shift'));
    }

    public function edit(Shift $shift)
    {
        return view('shift.edit', compact('shift'));
    }

        public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'nama_shift' => 'required|string|max:50',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $shift->update([
            'nama_shift' => $request->nama_shift,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('shift.index')
                        ->with('success', 'Shift berhasil diperbarui');
    }


    public function destroy(Shift $shift)
    {
        $shift->delete();
        return redirect()->route('shift.index')->with('success', 'Shift berhasil dihapus.');
    }
}