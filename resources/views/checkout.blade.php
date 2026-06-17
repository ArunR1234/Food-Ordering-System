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
            margin: auto;
            background: #111;
            padding: 30px;
            border-radius: 12px;
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            color: #ffb703;
            font-family: 'Great Vibes', cursive;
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
            font-weight: 600;
        }

        td img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .total {
            text-align: right;
            font-size: 20px;
            margin-top: 20px;
        }

        .checkout-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 12px;
        }

        .checkout-actions a,
        .checkout-actions button {
            background: #ffb703;
            color: #000;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .checkout-actions a:hover,
        .checkout-actions button:hover {
            background: #e0a106;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 92px;
            }

            .checkout-container {
                padding: 20px;
            }

            h2 {
                font-size: 30px;
            }

            table {
                min-width: 620px;
                font-size: 14px;
            }

            td img {
                width: 60px;
                height: 60px;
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

        @media (max-width: 480px) {
            .checkout-container {
                width: calc(100% - 20px);
                padding: 16px;
            }

            .total {
                text-align: left;
                font-size: 18px;
            }
        }
    </style>

    <div class="checkout-container">
        <h2>Checkout Preview</h2>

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
                    <tr>
                        <td data-label="Image"><img src="{{ asset($item->menu->image) }}" alt=""></td>
                        <td data-label="Product">{{ $item->menu->name }}</td>
                        <td data-label="Price">₹{{ $item->menu->price }}</td>
                        <td data-label="Quantity">{{ $item->quantity }}</td>
                        <td data-label="Subtotal">₹{{ $item->menu->price * $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <strong>Total: ₹{{ $total }}</strong>
        </div>

        <form action="{{ route('checkoutcomplete') }}" method="POST">
            @csrf
            <div class="checkout-actions">
                <a href="{{ route('cart') }}">Back to Cart</a>
                <button type="submit">Place Order</button>
            </div>
        </form>
    </div>
@endsection
