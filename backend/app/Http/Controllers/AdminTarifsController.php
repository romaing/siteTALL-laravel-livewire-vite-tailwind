<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminTarifsController extends Controller
{
    public function index()
    {
        return view('admin.tarifs');
    }
}
