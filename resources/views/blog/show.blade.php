@extends('layouts.app')

@section('content')
<section class="blog-detail py-5">
    <div class="container">
        <h2>{{ $post->title }}</h2>
        <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid mb-3" alt="{{ $post->title }}">
        <p>{!! nl2br(e($post->content)) !!}</p>
        <a href="{{ route('blog.index') }}" class="btn btn-secondary mt-3">Back to Blog</a>
    </div>
</section>
@endsection