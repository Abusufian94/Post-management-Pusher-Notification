<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\UserRepositoryInterface;
use App\Models\User;
use App\Models\Role;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class UserController extends Controller
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = $this->users->getRoles();
        return view('admin.users.index',compact('roles'));

    }
    public function datatable(Request $request)
    {
        
        $filters = [
            'role_name' => $request->input('role'), 
        ];

        $query = $this->users->dataTableQuery($filters);
        $search = $request->input('search.value');  

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return DataTables::eloquent($query)
            ->addColumn('actions', function (User $user) {
                return view('admin.users._actions', compact('user'))->render();
            })
            ->editColumn('created_at', function(User $user) {
                return $user->created_at->diffForHumans();
            })
            ->addColumn('role_name', function (User $user) {  
            return $user->role->name ?? 'No Role';
        })
            ->rawColumns(['actions'])
            ->toJson();
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user  = new User();
        $roles =$this->users->getRoles();

        return view('admin.users.create', compact('user', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
       
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $this->users->create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $user  = $this->users->find($id);
        abort_unless($user, 404);

        $roles = $this->users->getRoles();     
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, int $id)
    {
        $user = $this->users->find($id);   
        abort_unless($user, 404);

        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $this->users->update($user, $data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(int $id)
    {
        $user = $this->users->find($id);  
        abort_unless($user, 404);

        $this->users->delete($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

   
}
