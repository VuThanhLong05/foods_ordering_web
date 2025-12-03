<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequests;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.Customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.Customers.create');
    }

    public function store(CustomerRequests $request)
    {
        Customer::create($request->validated());
        return redirect()
            ->route('admin.customer.index')
            ->with('message', 'Thêm khách hàng thành công');
    }

    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.Customers.show', compact('customer'));
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.Customers.edit', compact('customer'));
    }

    public function update(CustomerRequests $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $customer->update($request->validated());

        return redirect()
            ->route('admin.customer.index')
            ->with('message', 'Sửa khách hàng thành công');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()
            ->route('admin.customer.index')
            ->with('message', 'Xóa khách hàng thành công');
    }
}
