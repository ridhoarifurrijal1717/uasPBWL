<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelatihController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string'],
            'jabatan' => ['required', 'string', 'max:120'],
            'pengalaman' => ['nullable', 'string', 'max:255'],
            'keahlian' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }

    public function index(): View
    {
        return view('admin.pelatih.index', ['daftar' => Pelatih::orderBy('nama')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.pelatih.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);
        if ($request->hasFile('foto')) {
            $data['foto'] = Upload::simpan($request->file('foto'), 'pelatih');
        }
        Pelatih::create($data);

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil ditambahkan.');
    }

    public function edit(Pelatih $pelatih): View
    {
        return view('admin.pelatih.edit', compact('pelatih'));
    }

    public function update(Request $request, Pelatih $pelatih): RedirectResponse
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);
        if ($request->hasFile('foto')) {
            Upload::hapus($pelatih->foto);
            $data['foto'] = Upload::simpan($request->file('foto'), 'pelatih');
        }
        $pelatih->update($data);

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil diperbarui.');
    }

    public function destroy(Pelatih $pelatih): RedirectResponse
    {
        Upload::hapus($pelatih->foto);
        $pelatih->delete();

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil dihapus.');
    }
}
