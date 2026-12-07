<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // public function create() {
    //     Log::info('=====inside create=====');
    //     return view('user.create');
    // }

    public function user() {
        Log::info('=====inside user=====');
        // routes to userID, accepts integer
        return view('user.edit', [
            'title' => 'User',
            'id' => 7
        ]);      
    }

    public function userDynamic($id) {
        Log::info('=====inside userDynamic=====');
        // routes to userID, accepts integer
        return view('user.edit', [
            'title' => 'User Dynamic',
            'id' => $id
        ]);  
    }

    public function userID($id) {
        Log::info('=====inside userID=====');
        return view('user.edit', [
            'title' => 'ID: '.$id,
            'userId' => $id
        ]);  
    }

    public function userEdits($id, $name) {
        Log::info('=====inside userEdits=====');
        Log::info('id = '.$id.', '.'name = '.$name);
        return view('user.edit', [
            'title' => 'ID: '.$id.' '.'Name: '.$name,
            'editsId' => $id,
            'editsName' => $name
        ]);  
    }

    public function userEdit($id) {
        Log::info('=====inside userEdit=====');
        return view('user.edit' , [ 'id' => $id, // key-value pair
                                    'name' => 'yeshua']); // trying multiple parameter;
        // Non-tedious way: use Compact
        // created associative array: names as keys, and their current values
        // return view('user.edit' ,  compact('id', /*'name'*/ ));
    }

    public function sample() {
        Log::info('=====inside sample=====');
        return view('user.sample');
    }    
    
    public function form() {
        Log::info('=====inside form=====');
        return view('user.form');
    }

    public function addUserView() {
        Log::info('====== inside add user view ======');
        $statuses = DB::table('statuses')->get();
        return view('user.create', compact('statuses'));
    }

    public function addUser(Request $request) {
        // dd($request);
        Log::info('====== inside add user ======');

        $firstName = $request->input('first_name');
        $middleName = $request->input('middle_name');
        $lastName = $request->input('last_name');
        $email = $request->input('email');
        $birthDate = $request->input('birth_date');
        $status = $request->input('status');

        DB::table('users')->insert([
            "first_name" => $firstName,
            "middle_name" => $middleName,
            "last_name" => $lastName,
            "email" => $email,
            "birth_date" => $birthDate,
            "created_at" => date('Y-m-d H:i:s'),
            "status_id" => $status
        ]);

        // $result = DB::table('users')->get();
        return redirect()->route('users.list'); //$result;
    }

    public function usersView () {
        // $users = DB::table('users')->get();
        $users = User::with('status')->get();
        // dd('$status');
        return view('user.list', compact('users'));
    }
}
