<?php

namespace App\Http\Controllers;

class ProfesseurController extends \Illuminate\Routing\Controller
{
    public function index()
    {
        return view('professeurs');
    }
}
