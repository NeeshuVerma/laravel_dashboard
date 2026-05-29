@extends('layouts.app')

@section('title', 'Product Details')

@section('content')

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow border-0">

                    <div class="card-header bg-info text-white">

                        <h3 class="mb-0">

                            Product Details

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row mb-3">

                            <div class="col-md-6">
                                <div class="text-center mb-4">

                                    @if ($product->image)
                                        <img src="{{ asset('products_images/' . $product->image) }}" width="150"
                                            class="img-thumbnail shadow">
                                    @else
                                        <p class="text-muted">No Image Available</p>
                                    @endif

                                </div>

                                <strong>ID :</strong>

                                {{ $product->id }}

                            </div>

                            <div class="col-md-6">

                                <strong>Category :</strong>

                                {{ $product->category->name }}

                            </div>



                        </div>

                        <div class="mb-3">

                            <strong>Name :</strong>

                            {{ $product->name }}

                        </div>

                        <div class="row mb-3">

                            <div class="col-md-6">

                                <strong>Price :</strong>

                                ${{ $product->price }}

                            </div>

                            <div class="col-md-6">

                                <strong>Stock :</strong>

                                {{ $product->stock }}

                            </div>

                        </div>

                        <div class="mb-4">

                            <strong>Status :</strong>

                            <span class="badge bg-success">

                                Active

                            </span>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('products.index') }}" class="btn btn-secondary">

                                Back

                            </a>

                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">

                                Edit Product

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
