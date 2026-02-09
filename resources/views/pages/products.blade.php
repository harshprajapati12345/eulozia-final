@extends('layouts.app')

@section('title', 'Products - Fashion Store')

@section('content')
<main class="py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar / Filters -->
            <div class="lg:w-1/4">
                <div class="bg-primary rounded-lg p-6">
                    <h2 class="text-xl font-bold text-secondary mb-6">Filters</h2>
                    <!-- Filters logic here -->
                </div>
            </div>

            <!-- Products Grid -->
            <div class="w-full lg:w-3/4">
                <div class="bg-primary rounded-lg p-6 mb-6">
                    <h1 class="text-2xl font-bold text-secondary mb-2">{{ ucfirst($category) }} Collection</h1>
                </div>

                <div id="productsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div class="product-card bg-primary rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300">
                            <div class="relative">
                                <a href="{{ route('products.show', $product['id']) }}">
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                        class="w-full h-64 object-cover">
                                </a>
                            </div>
                            <div class="p-4">
                                <h3 class="text-secondary font-semibold mb-2 truncate">{{ $product['name'] }}</h3>
                                <p class="text-accent text-sm mb-2">{{ $product['brand'] }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-secondary font-bold text-lg">₹{{ number_format($product['discounted_price']) }}</span>
                                    <button class="bg-accent text-primary px-4 py-2 rounded">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
