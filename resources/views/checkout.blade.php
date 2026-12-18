@extends('template')
@section('title', 'Checkout')

@section('content')
    <style>
        body {
            background: #000;
            color: #fff;
            padding-top: 100px;
            font-family: 'Open Sans', sans-serif;
        }

        .checkout-container {
            width: min(900px, calc(100% - 32px));
            margin: 0 auto 50px;
            background: #111;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(252, 191, 73, 0.1);
        }

        h2 {
            text-align: center;
            color: #ffb703;
            font-family: 'Open Sans', sans-serif;
            font-size: 36px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #222;
        }

        th {
            color: #ffb703;
            font-weight: 700;
        }

        td img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            text-align: right;
            font-size: 20px;
            margin-top: 20px;
            padding: 18px;
            border-radius: 10px;
            background: #181818;
            border: 1px solid rgba(255, 183, 3, 0.18);
        }

        .total strong {
            color: #ffb703;
        }

        .checkout-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 12px;
        }

        .checkout-actions a,
        .checkout-actions button,
        .empty-checkout a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            background: #ffb703;
            color: #000;
            padding: 12px 25px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .checkout-actions a {
            background: #2a2a2a;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .checkout-actions button:hover,
        .empty-checkout a:hover {
            background: #ffd166;
        }

        .checkout-actions a:hover {
            background: #333;
        }

        .empty-checkout {
            text-align: center;
            padding: 38px 18px;
            border: 1px dashed rgba(255, 183, 3, 0.35);
            border-radius: 12px;
            background: #151515;
        }

        .empty-checkout h3 {
            color: #ffb703;
            margin-bottom: 8px;
        }

        .empty-checkout p {
            color: #ccc;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 92px;
            }

            .checkout-container {
                width: calc(100% - 24px);
                padding: 20px;
            }

            h2 {
                font-size: 30px;
            }

            td img {
                width: 66px;
                height: 66px;
            }

            .checkout-actions {
                flex-direction: column;
            }

            .checkout-actions a,
            .checkout-actions button {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            td[data-label="Image"] {
                justify-content: center;
                padding-bottom: 14px !important;
            }

            td[data-label="Image"]::before {
                display: none;
            }

            td img {
                width: 100%;
                max-width: 230px;
                height: 150px;
                margin: 0;
            }

            .total {
                align-items: flex-start;
                flex-direction: column;
                text-align: left;
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .checkout-container {
                width: calc(100% - 18px);
                padding: 16px;
            }
        }
    </style>

    <div class="checkout-container">
        <h2>Checkout Preview</h2>

        @if ($cartItems->isEmpty())
            <div class="empty-checkout">
                <h3>No items to checkout</h3>
                <p>Add dishes to your cart before placing an order.</p>
                <a href="{{ route('menu') }}">Browse Menu</a>
            </div>
        @else
            <table class="responsive-card-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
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
                            <td data-label="Product">{{ $menuName }}</td>
                            <td data-label="Price">&#8377;{{ $menuPrice }}</td>
                            <td data-label="Quantity">{{ $item->quantity }}</td>
                            <td data-label="Subtotal">&#8377;{{ $menuPrice * $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total">
                <span>Order Total</span>
                <strong>&#8377;{{ number_format($total, 2) }}</strong>
            </div>

            <form action="{{ route('checkoutcomplete') }}" method="POST">
                @csrf
                <div class="checkout-actions">
                    <a href="{{ route('cart') }}">Back to Cart</a>
                    <button type="submit">Place Order</button>
                </div>
            </form>
        @endif
    </div>
@endsection
