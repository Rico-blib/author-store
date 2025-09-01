<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Author;
use App\Models\Book;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $usersCount   = User::count();
        $ordersCount  = Order::count();
        $authorsCount = Author::count();
        $booksCount   = Book::count();
        $postsCount   = Post::count();

        // recent orders (eager load items and limit)
        $recentOrders = Order::with('items')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'usersCount',
            'ordersCount',
            'authorsCount',
            'booksCount',
            'postsCount',
            'recentOrders'
        ));
    }
}
