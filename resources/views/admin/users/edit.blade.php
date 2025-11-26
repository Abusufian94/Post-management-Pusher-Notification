

@extends('adminlte::page')

@section('title', 'Create User')

@section('content_header')
    <div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Create User</h1>

        {{-- Breadcrumbs --}}
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.users.index') }}">Users</a>
            </li>
            <li class="breadcrumb-item active">Create User</li>
        </ol>
    </div>
    </div>
@stop

@section('content')
<div class="container mt-3">

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @method('PUT')
                @include('admin.users._form')
            </form>

        </div>
    </div>

</div>
@stop

