<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FanIdController extends Controller
{
    /**
     * Page Fan ID (formulaire simple).
     */
    public function index()
    {
        return view('fan-id');
    }
}


