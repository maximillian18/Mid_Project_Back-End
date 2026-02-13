<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::withCount(['borrowings as active_loans_count' => function($query) {
            $query->where('status', 'borrowed');
        }])->latest()->paginate(10);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        $lastMember = Member::latest()->first();
        $nextNumber = $lastMember ? ((int) substr($lastMember->member_code, 4)) + 1 : 1;
        $member_code = 'MBR-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('members.create', compact('member_code'));
    }

    public function store(Request $request)
    {
        $rules = [
            'member_code' => 'required|unique:members,member_code',
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:members,email',
            'phone'       => 'required',
            'address'     => 'required',
            'join_date'   => 'required|date',
        ];

        $messages = [
            'email.unique'       => 'Email ini sudah terdaftar sebagai anggota!',
            'email.email'        => 'Format email tidak valid.',
            'member_code.unique' => 'Kode anggota ini sudah digunakan.',
            'required'           => ':attribute wajib diisi.',
        ];

        $request->validate($rules, $messages);

        Member::create($request->all());

        return redirect()->route('members.index')->with('success', 'Anggota baru berhasil terdaftar!');
    }

    public function show(Member $member)
    {
        $member->load(['borrowings.details.book']);
        
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $rules = [
            'member_code' => 'required|unique:members,member_code,' . $member->id,
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:members,email,' . $member->id,
            'phone'       => 'required',
            'address'     => 'required',
            'join_date'   => 'required|date',
        ];

        $messages = [
            'email.unique' => 'Email ini sudah digunakan oleh anggota lain!',
            'email.email'  => 'Format email tidak valid.',
            'required'     => ':attribute wajib diisi.',
        ];

        $request->validate($rules, $messages);

        $member->update($request->all());

        return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Member $member)
    {
        $activeLoans = $member->borrowings()->where('status', 'borrowed')->count();

        if ($activeLoans > 0) {
            return back()->with('error', 'Gagal menghapus! Anggota ini masih memiliki ' . $activeLoans . ' peminjaman buku yang belum dikembalikan.');
        }

        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus!');
    }
}