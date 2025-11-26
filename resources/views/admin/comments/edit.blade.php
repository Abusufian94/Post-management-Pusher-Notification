@extends('adminlte::page')

@section('title', 'Edit Comment')

@section('content_header')
    <h1>Edit Comment for "{{ $post->title }}"</h1>
@stop

@section('content')
<div class="container mt-3">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.posts.comments.update', [$post->id, $comment->id]) }}" method="POST">
                @method('PUT')
                @include('admin.comments._form')
            </form>
        </div>
    </div>
</div>
@stop
