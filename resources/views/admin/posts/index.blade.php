@extends('adminlte::page')

@section('title', 'Posts')
@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Posts</h1>

        {{-- Breadcrumbs --}}
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Posts</li>
        </ol>
    </div>
@stop

@section('content')
<div class="container-fluid">

    <div class="mb-3 d-flex gap-2">
        <select id="filterAuthor" class="form-select w-auto mx-2 rounded">
            <option value="">All Authors</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>

        <a href="{{ route('admin.posts.create') }}" class="btn btn-success ms-2">
            <i class="fa fa-plus"></i> New Post
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="postsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Total Comments</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>
@stop



@section('js')


    <script>
    $(function () {
        let table = $('#postsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.posts.datatable') }}",
                data: function (d) {
                    d.user_id = $('#filterAuthor').val();
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'title', name: 'title' },
                { data: 'author', name: 'author.name' },
                { data: 'comments_count', name: 'comments_count' },
                { data: 'created_at', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ]
        });

        $('#filterAuthor').change(function () {
            table.ajax.reload();
        });
    });
    </script>
@stop
