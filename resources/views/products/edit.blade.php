@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow border-0">

                    <div class="card-header bg-warning text-dark">

                        <h3 class="mb-0">
                            Edit Product
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('products.update', $product->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">
                                    Category
                                </label>

                                <select name="category_id" class="form-select">

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>

                                            {{ $category->name }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Product Image

                                </label>

                                <input type="file" name="image" class="form-control">
                                @if ($product->image)
                                    <img src="{{ asset('products_images/' . $product->image) }}" width="80">
                                @endif

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Product Name

                                </label>

                                <input type="text" name="name" class="form-control" value="{{ $product->name }}">

                            </div>

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">

                                            Price

                                        </label>

                                        <input type="number" name="price" class="form-control"
                                            value="{{ $product->price }}">

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">

                                            Stock

                                        </label>

                                        <input type="number" name="stock" class="form-control"
                                            value="{{ $product->stock }}">

                                    </div>

                                </div>

                            </div>

                            <div class="d-flex justify-content-between">

                                <a href="{{ route('products.index') }}" class="btn btn-secondary">

                                    Back

                                </a>

                                <button class="btn btn-warning px-4">

                                    Update Product

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
