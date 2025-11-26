
@extends('adminlte::page')

@section('title', 'Create Post')

@section('content_header')
    <div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Create Post</h1>

        {{-- Breadcrumbs --}}
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.posts.index') }}">Posts</a>
            </li>
            <li class="breadcrumb-item active">Create Post</li>
        </ol>
    </div>
    </div>
@stop

@section('content')
<div class="container mt-3">

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST">
                @method('PUT')
                @include('admin.posts._form')
            </form>

        </div>
    </div>

</div>
@stop
