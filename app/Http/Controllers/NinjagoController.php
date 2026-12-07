<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NinjagoController extends Controller
{
    public function home() {
        //
    }
    public function pricing() {
        Log::info('=====inside Ninjago pricing=====');
        return view('ninjago.pricing');
    }
}
