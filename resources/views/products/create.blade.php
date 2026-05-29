@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow border-0">

                    <div class="card-header bg-primary text-white">

                        <h3 class="mb-0">
                            Add New Product
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">

                                    Category

                                </label>

                                <select name="category_id" class="form-select">

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">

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

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Product Name

                                </label>

                                <input type="text" name="name" class="form-control" placeholder="Enter Product Name">

                            </div>

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">

                                            Price

                                        </label>

                                        <input type="number" name="price" class="form-control" placeholder="Enter Price">

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">

                                            Stock

                                        </label>

                                        <input type="number" name="stock" class="form-control" placeholder="Enter Stock">

                                    </div>

                                </div>

                            </div>

                            <div class="d-flex justify-content-between">

                                <a href="{{ route('products.index') }}" class="btn btn-secondary">

                                    Back

                                </a>

                                <button type="submit" class="btn btn-success px-4">

                                    Add Product

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
