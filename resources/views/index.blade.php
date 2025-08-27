@extends('layout.app')


@section('title','home')

@section('content')
 <!-- Page Header -->
 <header class="masthead" style="background-image: url('assets/img/post-bg.jpg')">

    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="post-heading">
                    <h1>Man must explore, and this is exploration at its greatest</h1>
                    <h2 class="subheading">Problems look mighty small from 150 miles up</h2>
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


<div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <!-- Post preview-->
                    @auth
                        
                    @foreach ($posts as $post )
                    <div class="post-preview">
                        <a href="{{ route('posts') }}">
                            <h2 class="post-title">{{$post->title}}</h2>
                            <h3 class="post-subtitle">{{$post->content}}</h3>
                        </a>
                        <p class="post-meta">
                            Posted by
                            <a href="#!">{{$post->user_name}}</a>
                            {{ $post->created_at }}
                        </p>
                    </div>
                    @endforeach
                    
                    @else
            <div class="post-preview">
                        <a >
                            <h3 class="post-subtitle">Your posts will appear when you register on the site.</h3>
                        </a>

                    </div>

                    @endauth
                    <hr class="my-4" />
                    <!-- Pager-->
                    <div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Older Posts →</a></div>
                </div>
            </div>
        </div>
        @endsection
        