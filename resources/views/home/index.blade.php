@extends('layouts.app')

@section('title', 'Home - Fashion Store')

@section('content')
<section class="w-full">
    <div class="container mx-auto px-6 py-12">
        <div class="flex justify-center items-center">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                alt="Fashion Collection" class="w-full max-w-6xl h-96 object-cover shadow-lg">
        </div>
    </div>
</section>

<!-- Breadcrumb Section -->
<section class="bg-primary">
    <div class="container mx-auto px-6 py-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li>
                    <a href="{{ url('/') }}"
                        class="text-secondary transition-colors duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Home
                    </a>
                </li>
                <li class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('products.index') }}" class="ml-2 text-secondary transition-colors duration-300">Products</a>
                </li>
                <li class="flex items-center" aria-current="page">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="ml-2 text-secondary">Featured Collection</span>
                </li>
            </ol>
        </nav>
    </div>
</section>

<div class="container mx-auto">
    <h1 class="text-4xl font-bold mb-12 text-center">Featured Products</h1>

    <!-- Products Grid -->
    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4">
        @php
            $featuredProducts = [
                ['id' => 1, 'name' => 'A LUXURY HI FASHION DOUBLE POCKET CLUB SHIRT', 'variant' => 'RED & BLACK', 'price' => 22799, 'discounted' => 2239, 'percent' => '20%', 'image' => 'https://godevil.in/cdn/shop/products/paisely-design-printed-green-shirt-for-men-860980.jpg?v=1695318274'],
                ['id' => 2, 'name' => 'A LUXURY HI FASHION DOUBLE POCKET CLUB SHIRT', 'variant' => 'RED & BLACK', 'price' => 22799, 'discounted' => 2239, 'percent' => '20%', 'image' => 'https://www.ottostore.com/cdn/shop/files/ADS09041_1800x1800.jpg?v=1748666820'],
                ['id' => 3, 'name' => 'CHECKERED FORMAL SHIRT', 'variant' => 'RED & BLACK', 'price' => 22799, 'discounted' => 2239, 'percent' => '20%', 'image' => 'https://blackberrys.com/cdn/shop/files/Formal_Grey_Printed_Shirt_Wiper-MS013772G1-image1_1600x.jpg?v=1735213165'],
                ['id' => 4, 'name' => 'A LUXURY HI FASHION DOUBLE POCKET CLUB SHIRT', 'variant' => 'RED & BLACK', 'price' => 22799, 'discounted' => 2239, 'percent' => '20%', 'image' => 'https://godevil.in/cdn/shop/products/paisely-design-printed-green-shirt-for-men-860980.jpg?v=1695318274'],
            ];
        @endphp

        @foreach($featuredProducts as $item)
        <div class="product-card bg-primary overflow-hidden group flex flex-col h-full">
            <div class="relative overflow-hidden flex-shrink-0">
                <div class="product-carousel relative h-80 bg-gray-700">
                    <a href="{{ route('products.show', $item['id']) }}">
                        <div class="carousel-images flex transition-transform duration-500 ease-in-out h-full">
                            <div class="carousel-image flex-shrink-0 w-full h-full">
                                <img src="{{ $item['image'] }}"
                                    alt="Front View Shirt" class="w-full h-full object-cover" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <h3 class="product-title font-semibold mb-1 text-sm md:text-base">{{ $item['name'] }}</h3>
                <p class="product-variant text-secondary text-xs mb-3 flex-shrink-0">{{ $item['variant'] }}</p>
                <div class="price-container flex items-center space-x-2 mt-auto flex-shrink-0">
                    <span class="original-price text-secondary text-xs line-through">₹{{ number_format($item['price']) }}</span>
                    <span class="discounted-price text-secondary text-sm">₹{{ number_format($item['discounted']) }}</span>
                    <span class="discount-percent text-green-500 text-xs font-medium">{{ $item['percent'] }} </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Shop by Collection Section -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Shop by Collection</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @php
                $collections = [
                    ['category' => 'hoodies', 'name' => 'Hoodies', 'image' => 'https://blacksilver.in/wp-content/uploads/2018/07/White-Hoodie-copy.png'],
                    ['category' => 'tshirts', 'name' => 'T-Shirts', 'image' => 'http://pngimg.com/uploads/tshirt/tshirt_PNG5450.png'],
                    ['category' => 'joggers', 'name' => 'Joggers', 'image' => 'https://www.pngarts.com/files/3/Jogger-Pant-PNG-Download-Image.png'],
                    ['category' => 'cordsets', 'name' => 'Co-Ord Sets', 'image' => 'https://i.pinimg.com/originals/3d/72/b0/3d72b022ead18e8411c0edd68dff429b.png'],
                    ['category' => 'sweatshirts', 'name' => 'Sweatshirts', 'image' => 'https://i5.walmartimages.com/asr/49093c2c-f8ad-45a4-8c1a-b583c394d491_1.58dd1a7d1ea1ff52c06bf1afb9f9a0cf.jpeg'],
                    ['category' => 'polos', 'name' => 'Polos', 'image' => 'https://png.pngtree.com/png-clipart/20230313/original/pngtree-realistic-white-t-shirt-vector-for-mockup-png-image_8987565.png'],
                ];
            @endphp

            @foreach($collections as $col)
            <a href="{{ route('products.index', ['category' => $col['category']]) }}" class="flex flex-col items-center text-center group">
                <div class="w-full h-56 flex items-center justify-center  rounded-lg overflow-hidden">
                    <img src="{{ $col['image'] }}" 
                         alt="{{ $col['name'] }}" class="object-contain h-full w-full">
                </div>
                <p class="mt-2 font-medium">{{ $col['name'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="w-full">
    <div class="container mx-auto px-6 py-12">
        <div class="flex justify-center items-center">
            <img src="https://marketplace.canva.com/EAFT4iBtkRY/1/0/800w/canva-beige-brown-minimalist-casual-style-banner-landscape-nCTDUarPDJo.jpg"
                alt="Fashion Collection" class="w-full max-w-6xl h-96 object-cover shadow-lg">
        </div>
    </div>
</section>

<!-- 50-50 Image Section -->
<section class="py-16">
    <div class="container mx-auto px-6 mb-10">
        <h2 class="text-3xl font-bold text-center mb-12">Explore More Collections</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 w-full">
        <div class="overflow-hidden">
            <img src="https://i.pinimg.com/originals/c5/09/e4/c509e4ba4842c831aa60eb3a3b0aba50.jpg"
                 alt="Men's Collection"
                 class="w-full h-full object-cover">
        </div>
        <div class="overflow-hidden">
            <img src="https://i.pinimg.com/originals/2f/3c/48/2f3c48c766f2c27752f8d6b214877952.jpg"
                 alt="Women's Collection"
                 class="w-full h-full object-cover">
        </div>
    </div>
</section>

<!-- NEW ARRIVALS -->
<section class="py-16 bg-primary text-secondary">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">New Arrivals</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @for ($i = 1; $i <= 4; $i++)
                <div class="bg-primary p-4 rounded-lg text-center">
                    <img src="https://i.pinimg.com/originals/2f/3c/48/2f3c48c766f2c27752f8d6b214877952.jpg" class="w-full h-60 object-cover mb-4 rounded">
                    <h4 class="font-semibold">Casual Shirt {{ $i }}</h4>
                    <p class="text-sm text-gray-400">₹1,299</p>
                </div>
            @endfor
        </div>
    </div>
</section>

<!-- BEST SELLERS -->
<section class="py-16">
    <div class="container mx-auto bg-primary text-secondary">
        <h2 class="text-3xl font-bold text-center mb-12">Best Sellers</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @for ($i = 1; $i <= 4; $i++)
                <div class="p-4 border border-primary  text-center">
                    <img src="https://i.pinimg.com/originals/2f/3c/48/2f3c48c766f2c27752f8d6b214877952.jpg" class="w-full h-60 object-cover mb-4 rounded">
                    <h4 class="font-semibold">Premium Tee {{ $i }}</h4>
                    <p class="text-sm text-gray-400">₹999</p>
                </div>
            @endfor
        </div>
    </div>
</section>
@endsection
