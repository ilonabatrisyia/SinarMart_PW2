<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunas = Pengguna::orderBy('peran')->orderBy('nama')->get();
        $pengaturan = Pengaturan::current();

        return view('pengguna.index', compact('penggunas', 'pengaturan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:pengguna,username|alpha_dash',
            'peran' => 'required|in:pemilik,kasir,admin_gudang',
            'password' => 'required|string|min:8',
        ]);

        Pengguna::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'peran' => $data['peran'],
            'password_hash' => Hash::make($data['password']),
            'aktif' => true,
        ]);

        return back()->with('success', "Pengguna {$data['nama']} berhasil ditambahkan.");
    }

    public function toggleAktif(Pengguna $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->withErrors(['pengguna' => 'Tidak dapat menonaktifkan akun sendiri.']);
        }

        $pengguna->update(['aktif' => !$pengguna->aktif]);
        return back()->with('success', "Status akun {$pengguna->nama} diperbarui.");
    }

    public function updatePengaturan(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'nama_singkat' => 'required|string|max:50',
            'alamat_toko' => 'required|string|max:200',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'hapus_logo' => 'nullable|boolean',
        ]);

        $pengaturan = Pengaturan::current();

        if ($request->boolean('hapus_logo') && $pengaturan->logo_path) {
            Storage::disk('public')->delete($pengaturan->logo_path);
            $pengaturan->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            if ($pengaturan->logo_path) {
                Storage::disk('public')->delete($pengaturan->logo_path);
            }
            $pengaturan->logo_path = $request->file('logo')->store('logos', 'public');
        }

        $pengaturan->nama_toko = $data['nama_toko'];
        $pengaturan->nama_singkat = $data['nama_singkat'];
        $pengaturan->alamat_toko = $data['alamat_toko'];
        $pengaturan->save();

        return back()->with('success', 'Pengaturan toko dan logo berhasil diperbarui.');
    }
}
