@extends('template')
@section('title', 'Cart')

@section('content')
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: #000;
            color: #fff;
            margin: 0;
            padding-top: 100px;
        }

        .cart-container {
            width: min(980px, calc(100% - 32px));
            margin: 0 auto 50px;
            padding: 30px;
            background: #111;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(252, 191, 73, 0.1);
        }

        .cart-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
        }

        .cart-heading h2 {
            font-size: 36px;
            color: #ffb703;
            font-family: 'Open Sans', sans-serif;
            margin: 0;
        }

        .cart-heading span {
            color: #111;
            background: #ffb703;
            padding: 7px 14px;
            border-radius: 999px;
            font-weight: 700;
            white-space: nowrap;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .cart-table th,
        .cart-table td {
            padding: 13px 12px;
            text-align: center;
            border-bottom: 1px solid #242424;
            vertical-align: middle;
        }

        .cart-table th {
            color: #ffb703;
            font-weight: 700;
        }

        .cart-table td img {
            width: 82px;
            height: 82px;
            border-radius: 8px;
            object-fit: cover;
        }

        .product-name {
            font-weight: 700;
            color: #fff;
        }

        .price,
        .subtotal {
            color: #ffb703;
            font-weight: 700;
        }

        .qty-control {
            display: inline-grid;
            grid-template-columns: 38px 62px 38px;
            align-items: center;
            border: 1px solid rgba(255, 183, 3, 0.35);
            border-radius: 999px;
            overflow: hidden;
            background: #171717;
        }

        .qty-btn,
        .qty-input {
            height: 38px;
            border: 0;
            background: transparent;
            color: #fff;
            text-align: center;
            font-weight: 700;
        }

        .qty-btn {
            cursor: pointer;
            color: #ffb703;
            font-size: 18px;
            line-height: 1;
        }

        .qty-btn:hover {
            background: rgba(255, 183, 3, 0.16);
        }

        .qty-input {
            width: 62px;
            border-inline: 1px solid rgba(255, 255, 255, 0.08);
            outline: none;
        }

        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            margin: 0;
            -webkit-appearance: none;
        }

        .remove-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            background: rgba(233, 30, 99, 0.16);
            color: #ff6b9f;
            border: 1px solid rgba(233, 30, 99, 0.4);
            padding: 7px 13px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
        }

        .remove-btn:hover {
            background: #e91e63;
            color: #fff;
        }

        .cart-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 18px;
            padding: 18px;
            border-radius: 10px;
            background: #181818;
            border: 1px solid rgba(255, 183, 3, 0.18);
        }

        .cart-summary span {
            color: #ddd;
            font-weight: 700;
        }

        .cart-summary strong {
            color: #ffb703;
            font-size: 1.3rem;
        }

        .cart-save-status {
            min-height: 22px;
            margin-top: 8px;
            color: #2ecc71;
            font-size: 0.9rem;
            text-align: right;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            gap: 12px;
        }

        .cart-actions a,
        .empty-cart a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            color: #000;
            padding: 12px 24px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .primary-action,
        .empty-cart a {
            background: #ffb703;
        }

        .secondary-action {
            background: #2a2a2a;
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .primary-action:hover,
        .empty-cart a:hover {
            background: #ffd166;
        }

        .secondary-action:hover {
            background: #333;
        }

        .empty-cart {
            text-align: center;
            padding: 42px 20px;
            border: 1px dashed rgba(255, 183, 3, 0.35);
            border-radius: 12px;
            background: #151515;
        }

        .empty-cart i {
            color: #ffb703;
            font-size: 42px;
            margin-bottom: 16px;
        }

        .empty-cart h3 {
            color: #ffb703;
            margin-bottom: 8px;
            font-size: 1.35rem;
        }

        .empty-cart p {
            color: #ccc;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 92px;
            }

            .cart-container {
                width: calc(100% - 24px);
                padding: 20px;
            }

            .cart-heading h2 {
                font-size: 30px;
            }

            .cart-table {
                font-size: 14px;
            }

            .cart-table td img {
                width: 66px;
                height: 66px;
            }

            .cart-actions {
                flex-direction: column;
            }

            .cart-actions a {
                width: 100%;
            }
        }

        @media (max-width: 640px) {
            .cart-table tr {
                padding: 16px !important;
            }

            .cart-table td {
                align-items: center;
            }

            .cart-table td[data-label="Image"] {
                justify-content: center;
                padding-bottom: 14px !important;
            }

            .cart-table td[data-label="Image"]::before {
                display: none;
            }

            .cart-table td img {
                width: 100%;
                max-width: 230px;
                height: 150px;
                margin: 0;
            }

            .qty-control {
                grid-template-columns: 42px 64px 42px;
            }

            .cart-summary {
                align-items: flex-start;
                flex-direction: column;
            }

            .cart-save-status {
                text-align: left;
            }
        }

        @media (max-width: 480px) {
            .cart-container {
                width: calc(100% - 18px);
                padding: 16px;
                border-radius: 10px;
            }

            .cart-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .cart-heading h2 {
                font-size: 28px;
            }

            .empty-cart {
                padding: 34px 16px;
            }
        }
    </style>

    <div class="cart-container">
        <div class="cart-heading">
            <h2>Your Cart</h2>
            <span>{{ $cartItems->count() }} {{ $cartItems->count() === 1 ? 'item' : 'items' }}</span>
        </div>

        @if ($cartItems->isEmpty())
            <div class="empty-cart">
                <i class="fa-solid fa-cart-shopping"></i>
                <h3>Your cart is empty</h3>
                <p>Add your favorite dishes from the menu and they will appear here.</p>
                <a href="{{ route('menu') }}">Browse Menu</a>
            </div>
        @else
            <form action="{{ route('cartupdate') }}" method="POST">
                @csrf
                <table class="responsive-card-table cart-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $item)
                            @php
                                $menuName = $item->menu?->name ?? 'Unavailable Item';
                                $menuPrice = $item->menu?->price ?? 0;
                                $menuImage = $item->menu?->image;
                            @endphp
                            <tr>
                                <td data-label="Image">
                                    @if ($menuImage)
                                        <img src="{{ asset($menuImage) }}" alt="{{ $menuName }}">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>
                                <td data-label="Product" class="product-name">{{ $menuName }}</td>
                                <td data-label="Price" class="price">&#8377;{{ $menuPrice }}</td>
                                <td data-label="Quantity">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn decrease" aria-label="Decrease quantity">-</button>
                                        <input type="number" name="quantities[{{ $item->id }}]" class="qty-input"
                                            value="{{ $item->quantity }}" min="1">
                                        <button type="button" class="qty-btn increase" aria-label="Increase quantity">+</button>
                                    </div>
                                </td>
                                <td data-label="Subtotal" class="subtotal">&#8377;{{ $menuPrice * $item->quantity }}</td>
                                <td data-label="Remove">
                                    <a href="{{ route('cartremove', $item->id) }}" class="remove-btn">Remove</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="cart-summary">
                    <span>Order Total</span>
                    <strong class="total-amount">&#8377;{{ number_format($total, 2) }}</strong>
                </div>
                <div class="cart-save-status" aria-live="polite"></div>

                <div class="cart-actions">
                    <a href="{{ route('menu') }}" class="secondary-action">Continue Shopping</a>
                    <a href="{{ route('checkout') }}" class="primary-action">Proceed to Checkout</a>
                </div>
            </form>
        @endif
    </div>

    <script>
        $(function() {
            const currency = '\u20B9';
            let statusTimer;

            function readMoney(text) {
                return parseFloat(String(text).replace(/[^\d.]/g, '')) || 0;
            }

            function formatCurrency(amount) {
                return currency + amount.toFixed(2);
            }

            function setStatus(message, isError = false) {
                const status = $('.cart-save-status');
                status.text(message).css('color', isError ? '#ff6b9f' : '#2ecc71');
                clearTimeout(statusTimer);
                statusTimer = setTimeout(() => status.text(''), 1800);
            }

            function updateTotals() {
                let total = 0;
                $('.cart-table tbody tr').each(function() {
                    total += readMoney($(this).find('.subtotal').text());
                });
                $('.total-amount').text(formatCurrency(total));
            }

            function syncQuantity(input) {
                const row = input.closest('tr');
                const price = readMoney(row.find('.price').text());
                const qty = Math.max(1, parseInt(input.val(), 10) || 1);
                const subtotal = price * qty;

                input.val(qty);
                row.find('.subtotal').text(formatCurrency(subtotal));
                updateTotals();

                $.ajax({
                    url: "{{ route('cart.liveUpdate') }}",
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: input.attr('name').match(/\d+/)[0],
                        quantity: qty
                    },
                    success: function(res) {
                        if (res.success) {
                            setStatus('Cart updated');
                        } else if (res.error) {
                            setStatus(res.error, true);
                        }
                    },
                    error: function() {
                        setStatus('Failed to update quantity.', true);
                    }
                });
            }

            $('.qty-input').on('input', function() {
                syncQuantity($(this));
            });

            $('.qty-btn').on('click', function() {
                const input = $(this).siblings('.qty-input');
                const current = Math.max(1, parseInt(input.val(), 10) || 1);
                const next = $(this).hasClass('increase') ? current + 1 : Math.max(1, current - 1);
                input.val(next);
                syncQuantity(input);
            });

            updateTotals();

            @if (session('error'))
                toastr.error(@json(session('error')));
            @endif
            @if (session('success'))
                toastr.success(@json(session('success')));
            @endif
            @foreach ($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        });
    </script>

@endsection
