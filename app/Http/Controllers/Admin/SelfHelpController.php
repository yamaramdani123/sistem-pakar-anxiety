<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SelfHelp;
use App\Models\Gangguan;
use Illuminate\Http\Request;

class SelfHelpController extends Controller
{
    public function index()
    {
        $selfHelps = SelfHelp::with('gangguans')->orderBy('urutan')->paginate(10);
        return view('admin.self_help.index', compact('selfHelps'));
    }

    public function create()
    {
        $gangguans = Gangguan::all();
        return view('admin.self_help.create', compact('gangguans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tipe' => 'required|in:tip,exercise,video,article,resource',
            'icon' => 'nullable|string|max:100',
            'link' => 'nullable|string|max:500',
            'embed_url' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'gangguan_ids' => 'nullable|array',
            'gangguan_ids.*' => 'exists:gangguans,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $selfHelp = SelfHelp::create($validated);

        if ($request->has('gangguan_ids')) {
            $selfHelp->gangguans()->sync($request->gangguan_ids);
        }

        return redirect()->route('admin.self_help.index')
            ->with('success', 'Rekomendasi self-help berhasil ditambahkan.');
    }

    public function edit(SelfHelp $selfHelp)
    {
        $gangguans = Gangguan::all();
        $selectedIds = $selfHelp->gangguans->pluck('id')->toArray();
        return view('admin.self_help.edit', compact('selfHelp', 'gangguans', 'selectedIds'));
    }

    public function update(Request $request, SelfHelp $selfHelp)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tipe' => 'required|in:tip,exercise,video,article,resource',
            'icon' => 'nullable|string|max:100',
            'link' => 'nullable|string|max:500',
            'embed_url' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'gangguan_ids' => 'nullable|array',
            'gangguan_ids.*' => 'exists:gangguans,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $selfHelp->update($validated);

        if ($request->has('gangguan_ids')) {
            $selfHelp->gangguans()->sync($request->gangguan_ids);
        } else {
            $selfHelp->gangguans()->detach();
        }

        return redirect()->route('admin.self_help.index')
            ->with('success', 'Rekomendasi self-help berhasil diperbarui.');
    }

    public function destroy(SelfHelp $selfHelp)
    {
        $selfHelp->gangguans()->detach();
        $selfHelp->delete();

        return redirect()->route('admin.self_help.index')
            ->with('success', 'Rekomendasi self-help berhasil dihapus.');
    }
}