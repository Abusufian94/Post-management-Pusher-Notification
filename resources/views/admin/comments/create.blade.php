@extends('adminlte::page')

@section('title', 'New Comment')

@section('content_header')
    <h1>New Comment for "{{ $post->title }}"</h1>
@stop

@section('content')
<div class="container mt-3">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.posts.comments.store', $post->id) }}" method="POST">
                @include('admin.comments._form')
            </form>
        </div>
    </div>
</div>
@stop
