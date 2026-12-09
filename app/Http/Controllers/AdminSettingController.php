<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSettingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $elections = $user->isSuperAdmin() ? Election::with('package')->latest('id')->get() : collect();
        $election = $user->isSuperAdmin()
            ? ($request->query('election_id') ? Election::with('package')->find($request->query('election_id')) : Election::with('package')->latest('id')->first())
            : $user->activeElection();

        return view('admin.pengaturan', compact('election', 'elections'));
    }

    public function update(Request $request, Election $election)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $election->user_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'school_name' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:30'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $election->update([
            'title' => $data['title'],
            'school_name' => $data['school_name'],
            'location' => $data['school_name'],
            'period' => $data['period'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pengaturan jadwal dan informasi pemilihan berhasil disimpan.');
    }
}
