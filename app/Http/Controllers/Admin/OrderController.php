<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderStatusUpdated;
use App\Events\OrderUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderItemRequest;
use App\Http\Requests\OrderRequest;
use App\Jobs\GenerateInvoicePdfJob;


use App\Jobs\SendInvoiceEmailJob;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $invoiceService;

    // Sử dụng Dependency Injection để inject Service
    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }
    public function index()
    {
        //
        $orderItems = Order::with(['customer', 'payment'])
            ->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->where('deleted_at', null)
            ->paginate(10);
        return view('admin.Orders.index', compact('orderItems'));
    }



    public function show(string $id)
    {
        $order = Order::with(['promotion', 'customer', 'orderItem', 'payment'])->findOrFail($id);
        $orderItems = $order->orderItem;
        return view('admin.Orders.show', compact('order', 'orderItems'));
    }


    public function edit(string $id)
    {
        $order = Order::with(['promotion', 'customer', 'orderItem', 'payment'])->findOrFail($id);
        $foodItems = FoodItem::all();
        $categories = Category::all();
        $orderItems = $order->orderItem;
        return view('admin.Orders.edit', compact('order', 'orderItems', 'foodItems', 'categories'));
    }


    public function update(OrderRequest $request, string $id)
    {
        $order = Order::with('payment')->findOrFail($id);

        if ($order->status === 'finished') {
            return redirect()->back()->with('error', 'Không thể cập nhật đơn hàng ở trạng thái hoành thành.');
        } elseif ($order->status === 'canceled') {
            return redirect()->back()->with('error', 'Không thể cập nhật đơn hàng đã bị hủy.');
        }

        $order->update($request->validated());
        $paymentMethod =  $request->input('payment_method');
        $paymentStatus =  $request->input('payment_status');
        $paymentData = [
            'method' => $paymentMethod,
            'status' => $paymentStatus,
        ];

        if ($order->payment) {
            $order->payment->update($paymentData);
        }

        broadcast(new OrderStatusUpdated($order));

        $this->invoiceService->sendInvoice($order);
        return redirect()->back()->with('message', 'Đơn hàng đã được cập nhật thành công.');
    }



    public function updateItems(OrderItemRequest $request, string $id)
    {

        // Lấy OrderItem và tải trước Order để dùng trong Model Hook (tối ưu hiệu suất)
        $orderItem = OrderItem::with('order', 'foodItem')->findOrFail($id);

        if ($orderItem->order->status === 'finished') {
            return redirect()->back()->with('error', 'Không thể chỉnh sửa món ăn khi đơn hàng đã Hoàn thành.');
        }elseif ($orderItem->order->status === 'canceled') {
            return redirect()->back()->with('error', 'Không thể chỉnh sửa món ăn khi đơn hàng đã Hủy.');
        }

        $newQuantity = $request->input('food-item-quantity');
        $foodItem_id = $request->input('food_item_id');
        $itemName = $orderItem->name;

        if ($newQuantity <= 0) {
            $orderItem->delete(); // Kích hoạt OrderItem::deleted
            $message = "Đã xóa món '{$itemName}' khỏi đơn hàng.";
        } else {
            $orderItem->update([
                'quantity' => $newQuantity,
                'food_item_id' => $foodItem_id,
            ]);

            if ($newQuantity > $orderItem->getOriginal('quantity')) {
                $message = "Đã tăng số lượng món '{$itemName}' lên {$newQuantity}.";
            } else {
                $message = "Đã cập nhật số lượng món '{$itemName}' thành {$newQuantity}.";
            }
        }
        return redirect()->back()->with('message', $message);
    }


    public function createItems(OrderItemRequest $request, string $id)
    {
        $order = Order::with('orderItem')->findOrFail($id);

        if ($order->status === 'finished') {
            return redirect()->back()->with('error', 'Không thể thêm món ăn khi đơn hàng đã Hoàn thành.');
        }elseif ($order->status === 'canceled') {
            return redirect()->back()->with('error', 'Không thể thêm món ăn khi đơn hàng đã Hủy.');
        }

        $orderItems = $order->orderItem;
        $food_id = $request->input('food_item_id');
        $foodItem = FoodItem::findOrFail($food_id);
        $newQuantity = (int) $request->input('food-item-quantity');
        foreach ($orderItems as $orderItem) {
            if ($orderItem->food_item_id == $food_id) {
                $quantity = $orderItem->quantity + $newQuantity;
                $orderItem->update([
                    'quantity' => $quantity,
                    'food_item_id' => $food_id,
                ]);
                return redirect()->back()->with('message', "Đã thêm món '{$foodItem->name}' thành công.");
            } else $quantity = $newQuantity;
        }
        $price = $foodItem->price;
        $total = $price * $quantity;
        OrderItem::create([
            'order_id' => $id,
            'food_item_id' => $foodItem->id,
            'name' => $foodItem->name,
            'price' => $price,
            'quantity' => $quantity,
            'total' => $total
        ]);

        return redirect()->back()->with('message', "Đã thêm món '{$foodItem->name}' thành công.");
    }
    public function deleted()
    {
        $deletedOrder = Order::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('admin.Orders.deleted', compact('deletedOrder'));
    }

    public function getFoodItemsByCategory($category_id)
    {
        $foodItems = FoodItem::where('category_id', $category_id)->where('status', 1)->get(['id', 'name', 'price']);

        return response()->json($foodItems);
    }
}
