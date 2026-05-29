<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function order()
    {
        $orders = order::with('user')->Paginate(5);;
        $orderitems = OrderItem::with('order', 'product')->Paginate(5);;
    //   return  $orders;
        return view('order.order', compact('orders', 'orderitems'));
    }
}
