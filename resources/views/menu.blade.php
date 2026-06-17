@extends('template')
@section('title', 'Menu')

@section('content')
    <style>
        body {
            background: #000;
            color: #fff;
            margin: 0;
            padding-top: 88px;
            font-family: 'Open Sans', sans-serif;
        }

        .top-bar {
            display: flex;
            justify-content: center;
            padding: 24px 20px 8px;
        }

        .search-area {
            display: flex;
            align-items: center;
            gap: 10px;
            width: min(720px, 100%);
        }

        .search-box {
            display: flex;
            align-items: center;
            flex: 1;
            gap: 10px;
            background: #111;
            border-radius: 25px;
            padding: 6px;
            box-shadow: 0 0 6px rgba(252, 191, 73, 0.2);
            transition: 0.3s;
        }

        .search-box button {
            margin: 0;
            width: auto;
            flex: 0 0 120px;
        }


        .search-box input,
        .search-box button,
        .back-btn {
            height: 48px;
            min-height: 48px;
            border-radius: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            width: 100%;
            padding: 0 12px;
            background: #1c1c1c;
            border: 1px solid #fcbf49;
            outline: none;
            color: #fff;
            transition: 0.3s;
        }

        .search-box input::placeholder {
            color: #fcbf49;
        }

        .search-box input:focus {
            background: #222;
            border-color: #e6b347;
            box-shadow: 0 0 8px rgba(252, 191, 73, 0.4);
        }

        .search-box button,
        .back-btn {
            background: #fcbf49;
            border: none;
            color: #000;
            padding: 0 15px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .back-btn {
            flex: 0 0 120px;
        }

        .search-box button:hover,
        .back-btn:hover {
            background: #e6b347;
            box-shadow: 0 2px 8px rgba(252, 191, 73, 0.3);
            color: #000;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            padding: 30px;
        }

        .card {
            background: #111;
            border-radius: 12px;
            width: min(220px, 100%);
            padding: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(252, 191, 73, 0.2);
        }

        .card img {
            width: 100%;
            border-radius: 8px;
            height: 140px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        h3 {
            color: #fcbf49;
            margin: 10px 0;
            font-family: 'Great Vibes', cursive;
        }

        .price {
            font-weight: 700;
            color: #e91e63;
            margin: 8px 0;
        }

        .add-to-cart {
            background: #fcbf49;
            color: #000;
            border: none;
            padding: 10px;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 25px;
            width: 100%;
            font-weight: 600;
            transition: 0.3s;
        }

        .add-to-cart:hover {
            background: #e6b347;
            box-shadow: 0 2px 8px rgba(252, 191, 73, 0.3);
        }

        .floating-cart-btn {
            position: fixed;
            left: 20px;
            bottom: 20px;
            z-index: 9998;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #fcbf49;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
            transition: opacity 0.3s, transform 0.3s, background 0.3s;
        }

        .floating-cart-btn.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .floating-cart-btn:hover {
            background: #e6b347;
            color: #000;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 92px;
            }

            .top-bar {
                padding: 18px 16px 8px;
            }

            .card {
                width: calc(50% - 16px);
            }
        }

        @media (max-width: 480px) {
            .card-container {
                gap: 18px;
                padding: 18px;
            }

            .card {
                width: 100%;
                max-width: 320px;
            }

            .search-area {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 12px;
            }

            .search-box {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                background: transparent;
                border-radius: 0;
                padding: 0;
                box-shadow: none;
            }

            .search-box button,
            .back-btn {
                height: 48px;
                min-height: 48px;
                flex-basis: auto;
                width: 100%;
            }

            .floating-cart-btn {
                left: 14px;
                bottom: 14px;
                width: 52px;
                height: 52px;
                font-size: 21px;
            }
        }
    </style>

    <div class="top-bar">
        <div class="search-area">
            <form action="{{ route('menu.search') }}" method="GET" class="search-box">
                <input type="text" name="query" placeholder="Search menu..." value="{{ request('query') }}">
                <button type="submit">Search</button>
            </form>
            <a href="{{ route('menu') }}" class="back-btn">ALL</a>
        </div>
    </div>

    <div class="card-container">
        @forelse ($menus as $menu)
            <div class="card">
                <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}">
                <h3>{{ $menu->name }}</h3>
                <p class="price">₹{{ $menu->price }}</p>
                <button class="add-to-cart" data-id="{{ $menu->id }}">Add to Cart</button>
            </div>
        @empty
            <p>No menu items found.</p>
        @endforelse
    </div>

    <a href="{{ route('cart') }}" class="floating-cart-btn" id="floatingCartBtn" aria-label="Go to cart">
        <i class="fa-solid fa-cart-shopping"></i>
    </a>

    <script>
        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    </script>
    <script>
        const floatingCartBtn = document.getElementById('floatingCartBtn');

        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.dataset.id;

                fetch(`/add/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            toastr.success(data.success);
                            floatingCartBtn.classList.add('show');
                        } else if (data.error) {
                            toastr.error(data.error);
                        }
                    })
                    .catch(() => toastr.error('Something went wrong. Please try again.'));
            });
        });
    </script>

@endsection
