@extends('layouts.public')

@section('content')
    <section class="relative bg-gradient-to-br from-indigo-50 to-blue-100 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-3xl font-bold mb-6">Checkout</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- LEFT: Order Summary + MPESA Instructions --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Order Summary --}}
                    <div class="bg-white p-6 rounded-xl shadow">
                        <h2 class="text-xl font-semibold mb-4">Your Order</h2>

                        <div class="divide-y">
                            @foreach ($items as $row)
                                <div class="py-3 flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        @if ($row['book']->cover_path)
                                            <img src="{{ asset('storage/' . $row['book']->cover_path) }}"
                                                class="w-12 h-16 object-cover rounded">
                                        @endif
                                        <div>
                                            <p class="font-medium">{{ $row['book']->title }}</p>
                                            <p class="text-sm text-gray-500">Qty: {{ $row['qty'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold">Ksh{{ number_format($row['price'], 2) }}</p>
                                        <p class="text-sm text-gray-500">Subtotal:
                                            Ksh{{ number_format($row['line_total'], 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-4 mt-4 border-t flex items-center justify-between">
                            <span class="font-semibold">Total</span>
                            <span class="text-xl font-bold">Ksh{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    {{-- MPESA Instructions --}}
                    <div class="bg-white p-6 rounded-xl shadow">
                        <h2 class="text-xl font-semibold mb-2">Lipa na M-PESA</h2>
                        <p class="text-gray-700">Payment Instructions</p>
                        <ol class="mt-3 list-decimal ml-6 space-y-1 text-gray-700">
                            <li>On your Safaricom phone, open the M-PESA menu.</li>
                            <li>Select <span class="font-medium">Lipa Na M-PESA</span> then <span class="font-medium">Pochi
                                    La Biashara</span>.</li>
                            <li>Enter the Phone Number <span class="font-bold">0721154371</span>.</li>
                            <li>Enter exactly the amount due.</li>
                            <li>Complete the prompts to finish the transaction.</li>
                            <li>You’ll receive an SMS with a <span class="font-medium">Confirmation Code</span>.</li>
                        </ol>
                        <p class="mt-3 text-sm text-gray-500">
                            The fields for M-PESA confirmation will appear when you choose <strong>M-PESA</strong> as your
                            payment method on the right.
                        </p>
                    </div>
                </div>

                {{-- RIGHT: Billing/Shipping + Payment --}}
                <div>
                    <div class="bg-white p-6 rounded-xl shadow">
                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf

                            <h2 class="text-xl font-semibold mb-4">Billing & Shipping</h2>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Full Name</label>
                                    <input type="text" name="name" class="w-full border rounded px-3 py-2"
                                        value="{{ old('name', $lastOrder->name ?? (auth()->user()->name ?? '')) }}"
                                        required>

                                    @error('name')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Email</label>
                                    <input type="email" name="email" class="w-full border rounded px-3 py-2"
                                        value="{{ old('email', $lastOrder->email ?? (auth()->user()->email ?? '')) }}"
                                        required>

                                    @error('email')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                                    <input type="text" name="phone" class="w-full border rounded px-3 py-2"
                                        value="{{ old('phone', $lastOrder->phone ?? '') }}" required>

                                    @error('phone')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">County</label>
                                        <input type="text" name="county" class="w-full border rounded px-3 py-2"
                                            value="{{ old('county', $lastOrder->county ?? '') }}" required>

                                        @error('county')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Town</label>
                                        <input type="text" name="town" class="w-full border rounded px-3 py-2"
                                            value="{{ old('town', $lastOrder->town ?? '') }}" required>

                                        @error('town')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1">Street Address</label>
                                    <input type="text" name="street_address" class="w-full border rounded px-3 py-2"
                                        value="{{ old('street_address', $lastOrder->street_address ?? '') }}" required>

                                    @error('street_address')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Create account link --}}
                                <div class="text-sm mt-2">
                                    Don’t have an account?
                                    <a href="{{ route('register') }}" class="text-sky-700 hover:underline">Create one</a>
                                    (optional).
                                </div>
                            </div>

                            <h2 class="text-xl font-semibold mt-6 mb-3">Payment Method</h2>

                            <div class="space-y-3" id="payment-methods">
                                <label class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="mpesa" class="h-4 w-4"
                                        {{ old('payment_method') === 'mpesa' ? 'checked' : '' }} required>
                                    <span>M-PESA</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="cod" class="h-4 w-4"
                                        {{ old('payment_method') === 'cod' ? 'checked' : '' }} required>
                                    <span>Pay on Delivery</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="bank" class="h-4 w-4"
                                        {{ old('payment_method') === 'bank' ? 'checked' : '' }} required>
                                    <span>Bank Deposit</span>
                                </label>
                                @error('payment_method')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Conditionally visible: M-PESA fields --}}
                            <div id="mpesa-fields" class="mt-4 hidden">
                                <label class="block text-sm font-medium mb-1">M-PESA Confirmation Code</label>
                                <input type="text" name="mpesa_code" class="w-full border rounded px-3 py-2"
                                    value="{{ old('mpesa_code') }}">
                                @error('mpesa_code')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Conditionally visible: Bank option --}}
                            <div id="bank-fields" class="mt-4 hidden">
                                <label class="block text-sm font-medium mb-1">Select Bank</label>
                                <select name="bank_option" class="w-full border rounded px-3 py-2">
                                    <option value="">-- Choose bank --</option>
                                    <option value="KCB" {{ old('bank_option') === 'KCB' ? 'selected' : '' }}>KCB
                                    </option>
                                    <option value="Equity" {{ old('bank_option') === 'Equity' ? 'selected' : '' }}>Equity
                                    </option>
                                    <option value="Co-operative"
                                        {{ old('bank_option') === 'Co-operative' ? 'selected' : '' }}>Co-operative</option>
                                </select>
                                @error('bank_option')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button class="mt-6 w-full bg-sky-700 text-white py-3 rounded hover:bg-sky-900">
                                Confirm Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Simple JS to toggle payment-dependent fields --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const methodInputs = document.querySelectorAll('input[name="payment_method"]');
            const mpesa = document.getElementById('mpesa-fields');
            const bank = document.getElementById('bank-fields');

            function refresh() {
                const val = document.querySelector('input[name="payment_method"]:checked')?.value;
                mpesa.classList.toggle('hidden', val !== 'mpesa');
                bank.classList.toggle('hidden', val !== 'bank');

                // Enable/disable inputs so validation behaves nicely
                mpesa.querySelector('input[name="mpesa_code"]')?.toggleAttribute('disabled', val !== 'mpesa');
                bank.querySelector('select[name="bank_option"]')?.toggleAttribute('disabled', val !== 'bank');
            }

            methodInputs.forEach(i => i.addEventListener('change', refresh));
            refresh(); // initial state
        });
    </script>
@endsection
