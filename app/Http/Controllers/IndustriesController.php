<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndustriesController extends Controller
{
    public function banking() {
        return view('industries.banking');
    }

    public function engineering() {
        return view('industries.engineering');
    }

    public function infoTech() {
        return view('industries.info-tech');
    }

    public function infrastructure() {
        return view('industries.infrastructure');
    }

    public function manufacturing() {
        return view('industries.manufacturing');
    }

    public function oil() {
        return view('industries.oil');
    }

    public function pharmaceutical() {
        return view('industries.pharmaceutical');
    }

    public function port() {
        return view('industries.port');
    }

    public function power() {
        return view('industries.power');
    }

    public function realEstate() {
        return view('industries.real_estate');
    }

    public function chemical() {
        return view('industries.chemicals');
    }

    public function travel() {
        return view('industries.travel');
    }
}
