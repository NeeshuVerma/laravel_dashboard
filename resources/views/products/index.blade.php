@extends('layouts.app')

@section('title', 'Products')

@section('content')

    <h2 class="mb-4">Products Table</h2>

    <div class="row">

        {{-- Reusable Cards --}}
        <div class="col-md-4">
            <x-card title="Total Products">
                {{ count($products) }}
            </x-card>
        </div>

        <div class="col-md-4 ">
            <x-card title="In Stock">
                120
            </x-card>
        </div>

        <div class="col-md-4">
            <x-card title="Out of Stock">
                30
            </x-card>
        </div>

    </div>

    {{-- Products Table --}}
    <div class="card">

        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">

                <a href="{{ route('products.create') }}" class="btn btn-info">

                    Add Product

                </a>

                <form method="GET" class="d-flex gap-2">

                    <input type="text" name="search" class="form-control" placeholder="Search product">

                    <button class="btn btn-primary">

                        Search

                    </button>

                </form>

            </div>
            <br>

            <table class="table table-bordered table-hover">
                <thead class="table-danger">
                    <tr>
                        <th>ID</th>
                        <th>Category ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>

                            <td>{{ $product->id }}</td>

                            <td>{{ $product->category->name }}</td>

                            <td>{{ $product->name }}</td>

                            <td>${{ $product->price }}</td>

                            <td>{{ $product->stock }}</td>

                            <td>

                                @if ($product->image)
                                    <img src="{{ asset('products_images/' . $product->image) }}" width="60">
                                @endif

                            </td>

                            <td class="d-flex gap-2">

                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm">

                                    View

                                </a>

                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>

@endsection
