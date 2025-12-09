<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['owner', 'admin']);
    }



    public function create(User $user): response|bool
    {
        return in_array($user->role, ['owner', 'admin'])
            ? Response::allow()
            : Response::deny('Bạn không có quyền tạo người dùng mới.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): Response|bool
    {
        if ($user->role === 'owner') {
            if ($user->is($model)) {
                // Owner có thể chỉnh sửa chính mình, nhưng không được chỉnh sửa role (điều này được kiểm tra ở Controller/assignAdminRole)
                return Response::allow();
            }
            // Owner có thể chỉnh sửa người khác
            return Response::allow();
        }

        // 2. NGƯỜI DÙNG CÓ THỂ CẬP NHẬT CHÍNH MÌNH (tên, mật khẩu,...)
        if ($user->is($model)) {
            return Response::allow();
        }

        // 3. ADMIN: CHỈ CÓ THỂ CẬP NHẬT USER CÓ ROLE LÀ 'user'
        if ($user->role === 'admin' && $model->role === 'user') {
            return Response::allow();
        }

        return Response::deny('Bạn không có quyền cập nhật người dùng này.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): response|bool
    {
        if ($user->role === 'owner' && !$user->is($model) && $model->role !== 'owner') {
            return Response::allow();
        }

        return Response::deny('Bạn không có quyền xóa người dùng này.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }

    public function assignAdminRole(User $user, User $targetUser): Response|bool
    {
        // 1. KIỂM TRA ROLE BẮT BUỘC: Chỉ người dùng có role là 'owner' mới được phép.
        if ($user->role !== 'owner') {
            return Response::deny('Bạn không phải là Owner và không có quyền gán role Admin.');
        }

        // 2. KIỂM TRA TỰ GÁN: Owner không được tự gán/chỉnh sửa role của chính mình.
        if ($user->is($targetUser)) {
            return Response::deny('Owner không thể tự gán/chỉnh sửa role Admin cho chính mình.');
        }

        // 3. KIỂM TRA MỤC TIÊU CẤP CAO: Owner không được thay đổi role của Owner khác.
        if ($targetUser->role === 'owner') {
            return Response::deny('Owner không thể thay đổi role của một Owner khác.');
        }

        // Nếu tất cả các kiểm tra đều qua, Owner được phép gán/gỡ role 'admin' cho targetUser.
        return Response::allow();
    }
}
