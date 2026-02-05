<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CandidateController extends Controller
{
    // Show unverified candidates
    public function unverified()
    {
        $candidates = User::where('user_type', 'jobseeker')
                          ->whereNull('email_verified_at')
                          ->where('status', '!=', 'blocked')
                          ->get();

        return view('admin.candidates.unverified', compact('candidates'));
    }

    // Show verified candidates
    public function verified()
    {
        $candidates = User::where('user_type', 'jobseeker')
                          ->whereNotNull('email_verified_at')
                          ->where('status', '!=', 'blocked')
                          ->get();

        return view('admin.candidates.verified', compact('candidates'));
    }

    // Show blocked candidates
    public function blocked()
    {
        $candidates = User::where('status', 'blocked')->get();
        return view('admin.candidates.blocked', compact('candidates'));
    }

    // Mark candidate as verified
    public function markVerified($id)
    {
        $user = User::findOrFail($id);
        $user->email_verified_at = now();
        $user->status = 'active';
        $user->save();

        return redirect()->route('admin.verified-users')->with('success', 'Candidate verified successfully.');
    }

    // Block candidate
    public function markBlocked($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'blocked';   //  just update status
        $user->save();

        return redirect()->back()->with('success', 'Candidate blocked successfully.');
    }


    // Unblock candidate
    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return redirect()->route('admin.blocked-users')->with('success', 'Candidate unblocked successfully.');
    }
}
