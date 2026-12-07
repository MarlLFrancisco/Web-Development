<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalculateController extends Controller
{
    public function index(){
        Log::info('======inside index=====');
        return view('user.simpleUI');
    }

    public function compute(Request $request){
        Log::info('=====inside compute=====');
        //dd($request);
        $first_number = $request -> input('first_number');
        //dd($first_number);
        $second_number = $request -> input('second_number');

        $sum = $this->addition($first_number, $second_number);
        Log::info('sum = '.$sum);
        //dd($first_number);
        
        $diff = $this->subtraction($first_number, $second_number);
        $prod = $this->multiplication($first_number, $second_number);
        $quot = $this->division($first_number, $second_number);

        Log::info('=====end compute=====');
        return view('user.calculateResult', compact('sum','diff','prod','quot'));
    }

    private function addition($first_number, $second_number){
        return $first_number + $second_number;
    }

    private function subtraction($first_number, $second_number){
        return $first_number - $second_number;
    }

    private function multiplication($first_number, $second_number){
        return $first_number * $second_number;
    }

    private function division($first_number, $second_number){
        return $first_number / $second_number;
    }
}