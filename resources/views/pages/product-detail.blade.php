@extends('layouts.app')

@section('title', 'Product Details - Fashion Store')

@section('content')
<main class="py-8">
    <div class="container mx-auto px-2">
        <div class="flex flex-col lg:flex-row">
            <!-- Image Gallery -->
            <div class="w-full md:w-1/2 lg:w-3/5 mb-6 lg:mb-0">
                <div class="grid grid-cols-2 gap-4">
                    @foreach ($product['images'] as $image)
                        <img src="{{ $image }}" class="w-full h-full object-cover">
                    @endforeach
                </div>
            </div>

            <!-- Product Details -->
            <div class="w-full md:w-1/2 lg:w-2/5 ">
                <div class="bg-primary rounded-lg p-6 sticky top-4 text-center">
                    <h1 class="text-2xl font-bold text-secondary mb-2">{{ $product['name'] }}</h1>
                    <p class="text-accent text-lg mb-4">{{ $product['variant'] }}</p>
                    
                    <div class="flex items-center justify-center space-x-3 mb-4 ">
                        <span class="text-secondary text-xl font-bold">{{ $product['discounted_price'] }}</span>
                        <span class="text-accent text-sm line-through">{{ $product['original_price'] }}</span>
                    </div>

                    <button class="w-full bg-accent text-primary py-3 px-6 rounded font-semibold mb-3">ADD TO CART</button>
                    <button class="w-full bg-transparent border border-accent text-accent py-3 px-6 rounded font-semibold">BUY IT NOW</button>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
