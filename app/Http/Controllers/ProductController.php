<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Dòng này cực kỳ quan trọng

class ProductController extends Controller
{
    public function list()
    {
        // Lấy toàn bộ 50 sản phẩm từ database
        $products = Product::all(); 
        
        // Trả về view và truyền biến products sang
        return view('products', compact('products'));
    }
}