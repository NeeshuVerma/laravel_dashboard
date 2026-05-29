@extends('layouts.app')

@section('title', 'Order')

@section('content')

    <h2 class="mb-4">Order Table</h2>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-danger">
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Total Order</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->user_id }}</td>
                            <td>{{ $order->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        </div>

    </div>
    <h2>Order Iteam</h2>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Order ID</th>
                        <th>Product ID</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orderitems as $orderitem)
                        <tr>
                            <td>{{ $orderitem->id }}</td>
                            <td>{{ $orderitem->order_id }}</td>
                            <td>{{ $orderitem->product_id }}</td>
                            <td>{{ $orderitem->quantity }}</td>
                            <td>${{ $orderitem->price }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 d-flex justify-content-center">
                {{ $orderitems->links() }}
            </div>
        </div>
    </div>

@endsection
