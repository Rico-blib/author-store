<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function getCart()
    {
        return session()->get('cart', []); // [bookId => ['qty' => N]]
    }

    protected function putCart($cart)
    {
        session(['cart' => $cart]);
    }

    public function index()
    {
        $cart = $this->getCart();
        $ids  = array_keys($cart);

        $items = collect();
        $total = 0;

        if (!empty($ids)) {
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
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Book $book)
    {
        $cart = $this->getCart();
        $cart[$book->id]['qty'] = ($cart[$book->id]['qty'] ?? 0) + 1;
        $this->putCart($cart);

        return redirect()->route('cart.index')->with('success', 'Book added to cart.');
    }

    public function increment(Request $request, Book $book)
    {
        $cart = $this->getCart();

        if (isset($cart[$book->id])) {
            $cart[$book->id]['qty']++;
            $this->putCart($cart);
        }

        return back()->with('success', 'Quantity increased.');
    }

    public function decrement(Request $request, Book $book)
    {
        $cart = $this->getCart();

        if (isset($cart[$book->id])) {
            $cart[$book->id]['qty']--;

            if ($cart[$book->id]['qty'] <= 0) {
                unset($cart[$book->id]); // remove if zero
            }

            $this->putCart($cart);
        }

        return back()->with('success', 'Quantity decreased.');
    }

    public function remove(Request $request, Book $book)
    {
        $cart = $this->getCart();
        unset($cart[$book->id]);
        $this->putCart($cart);

        return back()->with('success', 'Removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }
}
