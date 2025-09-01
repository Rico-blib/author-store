<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty.');
        }

        // Build items & total
        $ids = array_keys($cart);
        $items = collect();
        $total = 0;

        $books = Book::whereIn('id', $ids)->get();
        foreach ($books as $book) {
            $qty = $cart[$book->id]['qty'] ?? 1;
            $price = $book->sale_price ?? $book->price;
            $lineTotal = $price * $qty;
            $total += $lineTotal;

            $items->push([
                'book' => $book,
                'qty' => $qty,
                'price' => $price,
                'line_total' => $lineTotal,
            ]);
        }

        // If user logged in → prefill from their last order
        $lastOrder = null;
        if (auth()->check()) {
            $lastOrder = \App\Models\Order::where('email', auth()->user()->email)
                ->latest()
                ->first();
        }

        return view('checkout.index', compact('items', 'total', 'lastOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:20',
            'county'         => 'required|string|max:255',
            'town'           => 'required|string|max:255',
            'street_address' => 'required|string|max:255',
            'payment_method' => 'required|in:mpesa,cod,bank',
            'mpesa_code'     => 'nullable|required_if:payment_method,mpesa|string|max:50',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // ✅ Recompute prices safely from DB
        $ids   = array_keys($cart);
        $books = Book::whereIn('id', $ids)->get()->keyBy('id');

        $total = 0;

        foreach ($cart as $bookId => $row) {
            if (!isset($books[$bookId])) {
                continue; // skip missing books
            }
            $book  = $books[$bookId];
            $price = $book->sale_price ?? $book->price;
            $qty   = max(1, (int)($row['qty'] ?? 1));
            $total += $price * $qty;
        }

        // ✅ Create order
        $order = Order::create([
            'user_id'        => auth()->id(),
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'phone'          => $validated['phone'],
            'county'         => $validated['county'],
            'town'           => $validated['town'],
            'street_address' => $validated['street_address'],
            'payment_method' => $validated['payment_method'],
            'mpesa_code'     => $validated['payment_method'] === 'mpesa'
                ? ($validated['mpesa_code'] ?? null)
                : null,
            'total'          => $total,
            'status'         => 'pending', // only pending/paid/failed
        ]);

        // ✅ Save order items with DB prices
        foreach ($cart as $bookId => $row) {
            if (!isset($books[$bookId])) continue;

            $book  = $books[$bookId];
            $price = $book->sale_price ?? $book->price;
            $qty   = max(1, (int)($row['qty'] ?? 1));

            $order->items()->create([
                'book_id'    => $book->id,
                'title'      => $book->title,
                'unit_price' => $price,
                'qty'        => $qty,
                'subtotal'   => $price * $qty,
            ]);
        }

        // clear cart
        session()->forget('cart');

        // ✅ Friendly success messages
        $msg = match ($validated['payment_method']) {
            'cod'   => 'Order placed! Pay on delivery. (Order #' . $order->id . ')',
            'mpesa' => 'Order placed! We will verify your M-PESA code shortly. (Order #' . $order->id . ')',
            'bank'  => 'Order placed! Please complete your bank deposit and notify us. (Order #' . $order->id . ')',
        };

        return redirect()->route('books.index')->with('success', $msg);
    }
}
