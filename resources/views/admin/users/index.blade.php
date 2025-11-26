@extends('adminlte::page')

@section('title', 'Manage Users')
@section('plugins.Datatables', true)

@section('content_header')
<h1>Manage Users</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex gap-2 ">
        <select id="filterRole" class="form-select mr-2 rounded" style="width: 200px;">
            <option value="">All Roles</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
            @endforeach
        </select>
    

        <a href="{{ route('admin.users.create') }}" class="btn btn-success ms-2"> <i class="fa fa-plus"></i> New User</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="usersTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@stop

@section('js')


<script>
$(function() {
    let table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.users.datatable') }}",
            data: function(d) {
                d.role = $('#filterRole').val();
            }
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
              { data: 'role_name' },
            { data: 'created_at' },
            { data: 'actions', orderable: false, searchable: false },
        ]
    });

    $('#filterRole').change(function() {
        table.ajax.reload();
    });

    
});
</script>
@stop
