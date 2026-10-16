<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Prodi SI UNJA',
            'name' => 'Regina x',
            'email' => 'emailkamu@example.com'
        ];

        return view('home', compact('data'));
    }
}