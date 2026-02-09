<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'all');
        
        // Sample product data (in real app, this would come from database)
        $products = [
            [
                'id' => 1,
                'name' => 'Oversized Cotton T-Shirt',
                'price' => 1999,
                'discounted_price' => 1499,
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'brand' => 'Urban Classic',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Black', 'White', 'Gray'],
                'material' => 'Cotton',
                'sleeve_length' => 'Full',
                'fit_type' => 'Oversized',
                'pattern' => 'Solid',
                'style' => 'Casual',
                'rating' => 4.5,
                'in_stock' => true,
                'gender' => 'Unisex'
            ],
            // ... (I'll add more in the seeder or just keep these for now)
        ];

        return view('pages.products', compact('products', 'category'));
    }

    public function show($id)
    {
        // Sample data for now
        $product = [
            'name' => 'REGULAR FIT PAISLEY PRINT SHIRT',
            'variant' => 'STROM - DARK BLUE',
            'original_price' => '₹2,999',
            'discounted_price' => '₹2,609',
            'discount_percent' => '13%',
            'description' => 'A regular fit paisley print shirt that combines comfort with style. Perfect for both casual and semi-formal occasions.',
            'features' => [
                'Regular fit for comfortable wear',
                'Paisley print design',
                'High-quality cotton fabric',
                'Machine washable'
            ],
            'sizes' => ['XS-36', 'S-38', 'M-40', 'L-42', 'XL-44', 'XXL-46', '3XL-46'],
            'images' => [
                'https://godevil.in/cdn/shop/products/paisely-design-printed-green-shirt-for-men-860980.jpg?v=1695318274',
                'https://www.ottostore.com/cdn/shop/files/ADS09041_1800x1800.jpg?v=1748666820',
                'https://blackberrys.com/cdn/shop/files/Formal_Grey_Printed_Shirt_Wiper-MS013772G1-image1_1600x.jpg?v=1735213165',
            ]
        ];

        return view('pages.product-detail', compact('product'));
    }
}
