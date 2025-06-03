<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyOrdersController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->orderBy('id', 'DESC')->paginate(5);

        return view('customer.my-orders', compact('orders'));
    }
}
