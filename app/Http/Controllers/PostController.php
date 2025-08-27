<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $post = Post::latest()->first();
        return view('post.index',compact('post'));
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {

       $validateData= $request->validate([
            'title'=>'required',
            'content'=>'required',
        ]);

        $posts = Post::create( $validateData);

        return redirect()->route('post.create')->with('success','Data Added Successfully');
    }



    public function showPosts()
    {
        $posts = Post::all();

        return view('index',compact('posts'));

    }

}
