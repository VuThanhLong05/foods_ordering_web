<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function before(User $user, Order $order): bool

    {
        if ($user->role == 'owner' || $user->role == 'admin' && $order->status == 'pending') {
            return true; // Bỏ qua tất cả các kiểm tra khác nếu là super-admin
        }else return false;
    }
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): response|bool
    {
        $editableStatuses = ['pending'];
        if (in_array($order->status, $editableStatuses)) {
            return true;
        }
        return Response::deny('Không thể chỉnh sửa đơn hàng ở trạng thái "' . $order->status . '". Chỉ có thể chỉnh sửa khi ở trạng thái "pending".');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
