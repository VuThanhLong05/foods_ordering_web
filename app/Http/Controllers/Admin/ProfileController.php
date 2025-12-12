<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('admin.Profiles.profile', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('admin.Profiles.edit', compact('user'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $data = $request->validated();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
            unset($data['old_password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.profile.profile')
            ->with('message', 'Cập nhật hồ sơ thành công!');
    }
}
