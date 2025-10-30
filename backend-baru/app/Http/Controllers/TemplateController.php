<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    // Lihat semua template (untuk admin web)
    public function index()
    {
        $templates = Template::with('kategori')->get();
        return view('admin.template.index', compact('templates'));
    }

    // Form edit (ubah data template)
    public function edit(Template $template)
    {
        return view('admin.template.edit', compact('template'));
    }

    // Update template (nama, harga, paket, foto)
    public function update(Request $request, Template $template)
{
    $validated = $request->validate([
        'nama_template' => 'required|string|max:255',
        'harga' => 'required|numeric|min:0',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
    ]);

    // kalau ada upload foto baru
    if ($request->hasFile('foto')) {
        if ($template->foto && Storage::exists('public/' . $template->foto)) {
            Storage::delete('public/' . $template->foto);
        }

        $path = $request->file('foto')->store('templates', 'public');
        $validated['foto'] = $path;
    }

    // pastikan 'paket' tidak diubah
    $validated['paket'] = $template->paket;

    $template->update($validated);

    return redirect()->route('admin.template.index')
        ->with('success', 'Template berhasil diperbarui!');
}
}
