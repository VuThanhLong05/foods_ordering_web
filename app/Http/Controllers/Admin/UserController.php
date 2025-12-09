<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.Users.index', compact('users'));
    }

    public function listSoftDeletes()
    {
        $listSoftDeletes = User::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('admin.Users.listSoftDeletes', compact('listSoftDeletes'));
    }

    public function restore(string $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return redirect()
            ->route('admin.user.index')
            ->with('message', 'Khôi phục người dùng thành công');
    }

    public function create()
    {  
        
        return view('admin.Users.create');
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $this->authorize('create');
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()
            ->route('admin.user.index')
            ->with('message', 'Thêm người dùng thành công');
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.Users.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.Users.edit', compact('user'));
    }

    public function update(UserRequest $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        unset($data['old_password']);

        if ($request->filled('password')) {

            if (!Hash::check($request->old_password, $user->password)) {
                return back()
                    ->withErrors(['old_password' => 'Mật khẩu cũ không chính xác.'])
                    ->withInput();
            }

            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.user.index')
            ->with('message', 'Sửa người dùng thành công');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()
            ->route('admin.user.index')
            ->with('message', 'Xóa người dùng thành công');
    }

    public function forceDelete(string $id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $user->forceDelete();

        return redirect()
            ->route('admin.user.listSoftDeletes')
            ->with('message', 'Xóa vĩnh viễn người dùng thành công!');
    }
}
