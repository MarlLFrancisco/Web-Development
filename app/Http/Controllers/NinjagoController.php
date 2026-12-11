<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\NUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NinjagoController extends Controller
{
    // USERS ----------------------------------------------
    public function showUserList() {
        Log::info("===== inside Users Page =====");

        $Users = NUser::withCount('blog')->orderBy('name')->get();

        return view('Ninjago.userList', compact('Users'));
    }

    public function addUser(Request $request) {
        Log::info("===== called addUser() =====");
       
        $User = NUser::create([
            'name' => $request->input('input_name'),
            'email' => $request->input('e_mail'),
        ]);

        return redirect()->route('userList.show')->with('success', "User {$User->name} Saved!");
    }


    // CREATE ---------------------------------------------
    public function showCreate() {
        Log::info("===== inside Create Page =====");

        $Users = NUser::with('blog')->get();

        return view('Ninjago.createBlog', compact('Users'));
    }

    public function addBlog(Request $request) {
        Log::info("===== called addBlog() =====");

        Blog::create ([
            'nuser_id' => $request->input('input_author'),
            'title' => $request->input('input_title'),
            'description' => $request->input('input_description'),
            'body' => $request->input('input_body')
        ]);

        return redirect()->route('blogs.show');
    }


    // BLOGS ----------------------------------------------
    public function showBlogs() {
        Log::info("===== inside Blogs Page =====");

        $Blogs = Blog::with('nuser')->get();

        return view('Ninjago.blog', compact('Blogs'));
    }

    
    // FROM ASSIGNMENT 1 ----------------------------------
    public function showPricing() {
        Log::info('=====inside Ninjago pricing=====');
        return view('ninjago.pricing');
    }
}
