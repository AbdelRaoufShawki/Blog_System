@extends('layout.app')

@section('title','create_about')

@section('content')

 <!-- Page Header -->
 <header class="masthead" style="background-image: url({{ asset('assets/img/about-bg.jpg' )}})">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="post-heading">
                    <h1>Create About</h1>
                </div>
            </div>
        </div>
    </div>
</header> 

<div class="container mt-5">
  <h2 class="mb-4">Add Title and Description</h2>
  <form method="POST" action="{{ route('about.store') }}">
    @csrf
    @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{$error}}</li>
        @endforeach
      </ul>
    </div>
    @endif
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="Enter title">
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" name='description' id="description" rows="4" placeholder="Enter description"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>






@endsection 