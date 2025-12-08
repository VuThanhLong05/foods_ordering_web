<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function home()
    {
        $categories = Category::paginate(8);
        $products = FoodItem::where('is_featured', true)->orderBy('created_at', 'desc')->get();
        return view('client.index', compact('categories', 'products'));
    }
}
