<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateAdler;
use App\Models\CandidateE2h;

class CandidateController extends Controller
{
    public function E2hindex()
    {
        // This is under construction
        $client_contacts = CandidateAdler::all();

        return view('admin.canidate_e2h.index', compact('client_contacts')); 
    }

    public function Adlerindex()
    {
        $candidates_adler = CandidateAdler::all();

        return view('admin.candidate_adler.index', compact('candidates_adler'));
    }

    public function show($id)
    {
        $candidate = CandidateAdler::findOrFail($id);
        return view('admin.candidate_adler.show', compact('candidate'));
    }
}
