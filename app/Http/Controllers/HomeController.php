<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Hàm index (Bài 1)
    public function index() {
        $data = [
            'name' => 'Nguyen Van A', 
            'age' => 20, 
            'school' => 'Đại học CNTT'
        ];
        return view('welcome', $data); 
    }

    // Hàm multiplication (Bài 4) - PHẢI NẰM TRONG CLASS
    public function multiplication($n) {
        if (!is_numeric($n)) {
            $error = "Giá trị '$n' không hợp lệ! Vui lòng nhập một số.";
            return view('multiplication', compact('error'));
        }

        return view('multiplication', compact('n'));
    }
} 