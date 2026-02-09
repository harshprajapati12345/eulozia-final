@extends('layouts.app')

@section('title', 'My Account - Fashion Store')

@section('content')
<div class="account-container max-w-7xl mx-auto px-4 py-8 mt-16">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Navigation -->
        <aside class="account-sidebar bg-black rounded-lg border border-gray-800 p-6 lg:col-span-1">
            <div class="user-profile text-center mb-8">
                <div class="avatar w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-3xl text-white"></i>
                </div>
                <div class="user-info">
                    <h3 class="text-xl font-semibold text-white">{{ $user['name'] }}</h3>
                    <p class="text-gray-300">{{ $user['email'] }}</p>
                    <p class="text-sm text-gray-400 mt-1">Member since {{ $user['member_since'] }}</p>
                </div>
            </div>

            <nav class="sidebar-nav space-y-2">
                <button onclick="switchTab('dashboard')" id="nav-dashboard"
                    class="nav-tab-btn w-full flex items-center px-4 py-3 rounded-lg bg-white text-black transition-all duration-300">
                    <i class="fas fa-chart-line mr-3"></i>
                    Dashboard
                </button>
                <button onclick="switchTab('profile')" id="nav-profile"
                    class="nav-tab-btn w-full flex items-center px-4 py-3 rounded-lg text-white hover:bg-gray-800 transition-all duration-300">
                    <i class="fas fa-user-edit mr-3"></i>
                    Profile Settings
                </button>
                <button onclick="switchTab('orders')" id="nav-orders"
                    class="nav-tab-btn w-full flex items-center justify-between px-4 py-3 rounded-lg text-white hover:bg-gray-800 transition-all duration-300">
                    <div class="flex items-center">
                        <i class="fas fa-shopping-bag mr-3"></i>
                        My Orders
                    </div>
                    <span class="notification bg-white text-black text-xs px-2 py-1 rounded-full">{{ count($orders) }}</span>
                </button>
                <button onclick="switchTab('addresses')" id="nav-addresses"
                    class="nav-tab-btn w-full flex items-center px-4 py-3 rounded-lg text-white hover:bg-gray-800 transition-all duration-300">
                    <i class="fas fa-map-marker-alt mr-3"></i>
                    Addresses
                </button>
                <a href="#" class="nav-item logout flex items-center px-4 py-3 rounded-lg text-red-400 hover:bg-gray-800 transition-all duration-300">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="account-content bg-black rounded-lg border border-gray-800 p-6 lg:col-span-3">
            <!-- Dashboard Tab -->
            <div class="tab-content" id="dashboard">
                <div class="content-header mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Dashboard</h1>
                    <p class="text-gray-300">Welcome back, {{ $user['name'] }}! Here's your business overview.</p>
                </div>

                <div class="stats-grid grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="stat-card bg-gray-900 border border-gray-800 rounded-lg p-6 flex items-center">
                        <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-shopping-bag text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">{{ count($orders) }}</h3>
                            <p class="text-gray-300">Total Orders</p>
                        </div>
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-white mb-6">Recent Orders</h2>
                <div class="space-y-4">
                    @foreach($orders as $order)
                    <div class="order-card bg-gray-900 border border-gray-800 rounded-lg p-6 hover:border-gray-700 transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-white">Order #{{ $order['id'] }}</h4>
                                <p class="text-gray-300 text-sm">{{ $order['date'] }}</p>
                            </div>
                            <span class="status-badge px-3 py-1 rounded-full text-sm font-medium bg-green-900 text-green-300">
                                {{ $order['status'] }}
                            </span>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div><p class="text-sm text-gray-400">Items</p><p class="text-white">{{ $order['items'] }}</p></div>
                            <div><p class="text-sm text-gray-400">Total</p><p class="text-white">₹{{ number_format($order['total']) }}</p></div>
                            <div><p class="text-sm text-gray-400">Payment</p><p class="text-green-400">{{ $order['payment'] }}</p></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Profile Tab -->
            <div class="tab-content hidden" id="profile">
                <h1 class="text-3xl font-bold text-white mb-6">Profile Settings</h1>
                <form class="space-y-6">
                    <div>
                        <label class="block text-white mb-2">Full Name</label>
                        <input type="text" value="{{ $user['name'] }}" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white">
                    </div>
                    <div>
                        <label class="block text-white mb-2">Email Address</label>
                        <input type="email" value="{{ $user['email'] }}" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-gray-400" readonly>
                    </div>
                    <button class="bg-white text-black px-6 py-3 rounded-lg font-bold">Save Changes</button>
                </form>
            </div>

            <!-- Orders Tab -->
            <div class="tab-content hidden" id="orders">
                <h1 class="text-3xl font-bold text-white mb-6">Order History</h1>
                <!-- Orders list (same as dashboard for now) -->
            </div>

            <!-- Addresses Tab -->
            <div class="tab-content hidden" id="addresses">
                <h1 class="text-3xl font-bold text-white mb-6">Saved Addresses</h1>
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                    <p class="text-gray-300">No addresses saved yet.</p>
                </div>
            </div>
        </main>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(tabId) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
        // Show selected tab content
        document.getElementById(tabId).classList.remove('hidden');
        
        // Update sidebar nav styling
        document.querySelectorAll('.nav-tab-btn').forEach(btn => {
            btn.classList.remove('bg-white', 'text-black');
            btn.classList.add('text-white', 'hover:bg-gray-800');
        });
        
        const activeBtn = document.getElementById('nav-' + tabId);
        activeBtn.classList.remove('text-white', 'hover:bg-gray-800');
        activeBtn.classList.add('bg-white', 'text-black');
    }
</script>
@endpush
@endsection
