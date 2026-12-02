<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar anggota.
     */
    public function index(Request $request)
    {
        $members = Member::when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis_nim', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Members/Index', [
            'members' => $members,
            'search' => $request->search,
        ]);
    }

    /**
     * Endpoint JSON untuk Live Search anggota.
     */
    public function search(Request $request)
{
    $kataKunci = $request->query('q', '');

    $members = Member::where(function ($query) use ($kataKunci) {
        $query->where('nama', 'like', "%{$kataKunci}%")
              ->orWhere('nis_nim', 'like', "%{$kataKunci}%");
    })
        ->latest()
        ->limit(10)
        ->get(['id', 'nama', 'nis_nim', 'no_hp', 'foto']);

    return response()->json($members);
}


public function cekNis(Request $request)
{
    // NIS/NIM yang sedang diketik
    $nisNim = $request->query('nis_nim', '');

    // ID anggota yang diabaikan ketika melakukan edit
    $abaikanId = $request->query('abaikan');

    // Periksa apakah NIS/NIM sudah digunakan anggota lain
    $sudahDipakai = Member::where('nis_nim', $nisNim)
        ->when($abaikanId, function ($query, $id) {
            $query->where('id', '!=', $id);
        })
        ->exists();

    // Kirim hasil dalam bentuk JSON
    return response()->json([
        'tersedia' => !$sudahDipakai,
    ]);
}


    /**
     * Menampilkan form tambah anggota.
     */
    public function create()
    {
        return inertia('Members/Create');
    }

    /**
     * Menyimpan anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('members', 'public');
        }

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail anggota.
     */
    public function show(string $id)
    {
        $member = Member::findOrFail($id);

        return inertia('Members/Show', [
            'member' => $member,
        ]);
    }

    /**
     * Menampilkan form edit anggota.
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);

        return inertia('Members/Edit', [
            'member' => $member,
        ]);
    }

    /**
     * Memperbarui data anggota.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($member->foto) {
                Storage::disk('public')->delete($member->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('members', 'public');
        }

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Menghapus anggota.
     */
    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);

        if ($member->foto) {
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}
