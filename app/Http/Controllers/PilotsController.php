<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pilots;

class PilotsController extends Controller
{
    //
    public function index() {
        $pilots = Pilots::orderBy('id', 'desc')->get();
        return view('pilots.index', ['pilots' => $pilots]);
    }
}
