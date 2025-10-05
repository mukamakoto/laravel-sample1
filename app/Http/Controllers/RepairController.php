<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index()
    {
        // repair.blade.php を返す
        return view('repair');
    }
}
