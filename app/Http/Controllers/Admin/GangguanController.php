<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGangguanRequest;
use App\Http\Requests\UpdateGangguanRequest;
use App\Models\Gangguan;

class GangguanController extends Controller
{
    public function index()
    {
        $gangguans = Gangguan::withCount('basisPengetahuans')->latest()->paginate(10);
        return view('admin.gangguan.index', compact('gangguans'));
    }

    public function create()
    {
        return view('admin.gangguan.create');
    }

    public function store(StoreGangguanRequest $request)
    {
        Gangguan::create($request->validated());

        return redirect()->route('admin.gangguan.index')
            ->with('success', 'Gangguan berhasil ditambahkan.');
    }

    public function edit(Gangguan $gangguan)
    {
        return view('admin.gangguan.edit', compact('gangguan'));
    }

    public function update(UpdateGangguanRequest $request, Gangguan $gangguan)
    {
        $gangguan->update($request->validated());

        return redirect()->route('admin.gangguan.index')
            ->with('success', 'Gangguan berhasil diperbarui.');
    }

    public function destroy(Gangguan $gangguan)
    {
        $gangguan->delete();

        return redirect()->route('admin.gangguan.index')
            ->with('success', 'Gangguan berhasil dihapus.');
    }
}
