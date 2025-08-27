@extends('layout.app')

@section('title','About')

@section('content')




 <!-- Page Header -->
 <header class="masthead" style="background-image: url({{ asset('assets/img/about-bg.jpg') }})">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="post-heading">
                    <h1>About Me</h1>
                    <span class="meta">
                        Posted by
                        <a href="#!">Start Bootstrap</a>
                        on August 24, 2023
                    </span>
                </div>
            </div>
        </div>
    </div>
</header> 




<main class="mb-4">
    <div class="container px-4 px-lg-5">
        <a href="{{ route('about.create') }}" class="btn btn-primary">Add About</a>
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <h1>{{$about->title}}</h1>
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <p>{{$about->description}}</p>
                    </div>
                </div>
            </div>
        </main>









@endsection  