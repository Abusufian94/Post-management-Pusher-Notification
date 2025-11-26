@extends('adminlte::page')

@section('title', 'Comments for: ' . $post->title)

@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>
            <h1>Comments for: "{{ $post->title }}"</h1>
        </div>
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Posts</a></li>
            <li class="breadcrumb-item active">Comments</li>
        </ol>
    </div>
@stop

@section('content')
<div class="container mt-3">

    <div class="mb-3 d-flex gap-2">
        <select id="filterAuthor" class="form-select w-auto mx-2">
            <option value="">All Authors</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>

        <a href="{{ route('admin.posts.comments.create', $post->id) }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> New Comment
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="commentsTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Author</th>
                        <th>Content</th>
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
    let table = $('#commentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.posts.comments.datatable', $post->id) }}",
            data: function (d) {
                d.user_id = $('#filterAuthor').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'user', name: 'user.name' },
            { data: 'body', name: 'body' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', orderable: false, searchable: false },
        ]
    });

    $('#filterAuthor').change(function () {
        table.ajax.reload();
    });
});
</script>
@stop
