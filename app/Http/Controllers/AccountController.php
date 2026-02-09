<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        // Sample data for the account page
        $user = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'member_since' => 'Jan 2024'
        ];

        $orders = [
            [
                'id' => 1001,
                'date' => 'Mar 15, 2024 2:30 PM',
                'status' => 'Delivered',
                'items' => 3,
                'total' => 8450,
                'payment' => 'Paid'
            ],
            [
                'id' => 1002,
                'date' => 'Mar 12, 2024 10:15 AM',
                'status' => 'Processing',
                'items' => 5,
                'total' => 12340,
                'payment' => 'Paid'
            ]
        ];

        return view('account.index', compact('user', 'orders'));
    }
}
