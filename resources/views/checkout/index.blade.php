@extends('layouts.app')

@section('title', 'Checkout - Fashion Store')

@section('content')
<main class="min-h-screen py-12">
    <div class="container mx-auto px-6">
        <h1 class="text-4xl font-bold mb-8">Checkout</h1>
        
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-12 text-center">
            <div class="mb-6">
                <svg class="w-20 h-20 text-accent mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-accent text-lg mb-6">Checkout process is coming soon.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-secondary text-primary px-8 py-3 rounded-lg font-bold hover:bg-accent transition-colors">Back to Products</a>
        </div>
    </div>
</main>
@endsection
