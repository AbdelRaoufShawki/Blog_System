<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::latest()->first();
        return view('about.index',compact('about'));
    }

    public function create()
    {
        return view('about.create');
    }
  
    public function store(Request $request)
    {
      $validateData =  $request->validate([
            'title'=>'required|min:3',
            'description'=>'required|min:5',
        ]);

        $about= About::create($validateData);

        return redirect()->route('about.create')->with('success','Data Added Successfuly');
    }
}
