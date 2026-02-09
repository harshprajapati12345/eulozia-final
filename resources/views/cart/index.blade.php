@extends('layouts.app')

@section('title', 'Shopping Cart - Fashion Store')

@section('content')
<main class="min-h-screen py-12">
    <div class="container mx-auto px-6">
        <h1 class="text-4xl font-bold mb-8">Your Cart</h1>
        
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-12 text-center">
            <div class="mb-6">
                <svg class="w-20 h-20 text-accent mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <p class="text-accent text-lg mb-6">Your cart is currently empty.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-secondary text-primary px-8 py-3 rounded-lg font-bold hover:bg-accent transition-colors">Continue Shopping</a>
        </div>
    </div>
</main>
@endsection
