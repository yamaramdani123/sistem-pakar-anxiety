<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBasisPengetahuanRequest;
use App\Http\Requests\UpdateBasisPengetahuanRequest;
use App\Models\BasisPengetahuan;
use App\Models\Gejala;
use App\Models\Gangguan;

class BasisPengetahuanController extends Controller
{
    public function index()
    {
        $basisPengetahuans = BasisPengetahuan::with(['gejala', 'gangguan'])->latest()->paginate(10);
        return view('admin.basis_pengetahuan.index', compact('basisPengetahuans'));
    }

    public function create()
    {
        $gejalas = Gejala::all();
        $gangguans = Gangguan::all();
        return view('admin.basis_pengetahuan.create', compact('gejalas', 'gangguans'));
    }

    public function store(StoreBasisPengetahuanRequest $request)
    {
        BasisPengetahuan::create($request->validated());

        return redirect()->route('admin.basis-pengetahuan.index')
            ->with('success', 'Basis pengetahuan berhasil ditambahkan.');
    }

    public function edit(BasisPengetahuan $basis_pengetahuan)
    {
        $gejalas = Gejala::all();
        $gangguans = Gangguan::all();
        return view('admin.basis_pengetahuan.edit', compact('basis_pengetahuan', 'gejalas', 'gangguans'));
    }

    public function update(UpdateBasisPengetahuanRequest $request, BasisPengetahuan $basis_pengetahuan)
    {
        $basis_pengetahuan->update($request->validated());

        return redirect()->route('admin.basis-pengetahuan.index')
            ->with('success', 'Basis pengetahuan berhasil diperbarui.');
    }

    public function destroy(BasisPengetahuan $basis_pengetahuan)
    {
        $basis_pengetahuan->delete();

        return redirect()->route('admin.basis-pengetahuan.index')
            ->with('success', 'Basis pengetahuan berhasil dihapus.');
    }
}
