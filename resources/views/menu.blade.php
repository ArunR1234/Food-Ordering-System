@extends('template')
@section('title', 'Menu')

@section('content')
    @php
        $categories = isset($categories) ? $categories : collect();
        $activeCategory = request('category', 'all');
        $activeSort = request('sort', 'name');
        $hasFilters = request()->filled('query') || ($activeCategory && $activeCategory !== 'all') || $activeSort !== 'name';
    @endphp

    <style>
        body {
            background: #070707;
            color: #fff;
            margin: 0;
            padding-top: 88px;
            font-family: 'Open Sans', sans-serif;
        }

        .menu-page {
            width: min(980px, calc(100% - 32px));
            margin: 0 auto;
            padding: 26px 0 90px;
        }

        .menu-toolbar {
            background: #111;
            border: 1px solid rgba(252, 191, 73, 0.25);
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.24);
        }

        .toolbar-top {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) 180px 170px auto;
            gap: 12px;
            align-items: center;
        }

        .field {
            position: relative;
            min-width: 0;
        }

        .field i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #fcbf49;
            pointer-events: none;
        }

        .field input,
        .field select {
            width: 100%;
            height: 48px;
            min-height: 48px;
            border: 1px solid rgba(252, 191, 73, 0.38);
            border-radius: 8px;
            background: #1a1a1a;
            color: #fff;
            outline: none;
            padding: 0 14px 0 40px;
            font-weight: 600;
        }

        .field select {
            cursor: pointer;
            appearance: none;
        }

        .field input:focus,
        .field select:focus {
            border-color: #fcbf49;
            box-shadow: 0 0 0 3px rgba(252, 191, 73, 0.12);
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .tool-btn,
        .clear-btn {
            width: 100%;
            height: 48px;
            min-height: 48px;
            border-radius: 8px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            appearance: none;
            box-sizing: border-box;
        }

        .tool-btn {
            background: #fcbf49;
            color: #090909;
        }

        .clear-btn {
            background: #242424;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .category-strip {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 16px 0 2px;
            scrollbar-width: thin;
        }

        .category-chip {
            flex: 0 0 auto;
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            border-radius: 8px;
            background: #1d1d1d;
            color: #d8d8d8;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 700;
            font-size: 0.92rem;
        }

        .category-chip.active {
            background: #fcbf49;
            color: #090909;
            border-color: #fcbf49;
        }

        .menu-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 24px 2px 16px;
            color: #cfcfcf;
            font-weight: 700;
        }

        .menu-meta strong {
            color: #fcbf49;
        }

        .menu-list {
            width: 100%;
            margin: 0;
            background: #111;
            border: 1px solid rgba(252, 191, 73, 0.25);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.24);
        }

        .menu-card {
            min-width: 0;
            background: #111;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
            display: grid;
            grid-template-columns: minmax(0, 1fr) 176px;
            gap: 24px;
            padding: 18px;
            transition: background 0.25s ease;
        }

        .menu-card:last-child {
            border-bottom: 0;
        }

        .menu-card:hover {
            background: #151515;
        }

        .menu-media {
            width: 100%;
            position: relative;
            padding-bottom: 18px;
        }

        .menu-image {
            width: 176px;
            height: 126px;
            background: #202020;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fcbf49;
            font-size: 2rem;
            border-radius: 8px;
            overflow: hidden;
        }

        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .menu-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 9px;
            min-width: 0;
            max-width: 560px;
        }

        .menu-title-row {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .menu-title {
            margin: 0;
            color: #fff;
            font-size: 1.12rem;
            line-height: 1.32;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .menu-price {
            color: #fff;
            font-weight: 900;
            font-size: 1rem;
        }

        .menu-category {
            width: fit-content;
            max-width: 100%;
            padding: 5px 9px;
            border-radius: 8px;
            background: rgba(252, 191, 73, 0.12);
            color: #fcbf49;
            font-size: 0.82rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .menu-details {
            width: min(100%, 430px);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }

        .detail-pill {
            min-height: 30px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 10px;
            border-radius: 8px;
            background: #1b1b1b;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #cfcfcf;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .detail-pill i {
            color: #fcbf49;
        }

        .add-to-cart {
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 112px;
            height: 40px;
            border: 1px solid rgba(252, 191, 73, 0.45);
            border-radius: 8px;
            background: #fff;
            color: #1b7f43;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
        }

        .quantity-selector {
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 112px;
            height: 40px;
            border: 1px solid rgba(252, 191, 73, 0.45);
            border-radius: 8px;
            background: #fff;
            color: #1b7f43;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 900;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
            overflow: hidden;
            padding: 0;
        }

        .quantity-selector button {
            background: none;
            border: none;
            color: #1b7f43;
            width: 32px;
            height: 100%;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
        }

        .quantity-selector button:hover {
            background: rgba(27, 127, 67, 0.1);
        }

        .quantity-selector .qty-value {
            color: #1b7f43;
            font-size: 0.95rem;
            font-weight: 900;
            user-select: none;
        }

        .add-to-cart:hover,
        .tool-btn:hover {
            background: #e6b347;
            color: #090909;
        }

        .empty-menu {
            min-height: 260px;
            border: 1px dashed rgba(252, 191, 73, 0.4);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #d8d8d8;
            background: #101010;
            padding: 24px;
            font-weight: 700;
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

        @media (max-width: 900px) {
            .toolbar-top {
                grid-template-columns: 1fr 1fr;
            }

            .toolbar-actions {
                grid-column: 1 / -1;
            }

            .tool-btn,
            .clear-btn {
                flex: 1;
            }
        }

        @media (max-width: 640px) {
            body {
                padding-top: 92px;
            }

            .menu-page {
                width: calc(100% - 20px);
                padding-top: 18px;
            }

            .menu-toolbar {
                padding: 14px;
            }

            .toolbar-top {
                grid-template-columns: 1fr;
            }

            .toolbar-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .menu-meta {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }

            .menu-card {
                grid-template-columns: minmax(0, 1fr) 124px;
                gap: 12px;
                padding: 14px;
            }

            .menu-image {
                width: 124px;
                height: 104px;
            }

            .add-to-cart,
            .quantity-selector {
                width: 96px;
                height: 38px;
            }

            .quantity-selector button {
                width: 28px;
            }

            .menu-title {
                font-size: 1rem;
            }

            .menu-details {
                display: none;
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

    <main class="menu-page">
        <form action="{{ route('menu') }}" method="GET" class="menu-toolbar">
            <div class="toolbar-top">
                <div class="field">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="text" name="query" placeholder="Search dishes or categories" value="{{ request('query') }}">
                </div>

                <div class="field">
                    <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    <select name="category">
                        <option value="all">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
                    <select name="sort">
                        <option value="name" @selected($activeSort === 'name')>Name</option>
                        <option value="price_low" @selected($activeSort === 'price_low')>Price Low</option>
                        <option value="price_high" @selected($activeSort === 'price_high')>Price High</option>
                        <option value="newest" @selected($activeSort === 'newest')>Newest</option>
                    </select>
                </div>

                <div class="toolbar-actions">
                    <button type="submit" class="tool-btn">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        Apply
                    </button>
                    @if ($hasFilters)
                        <a href="{{ route('menu') }}" class="clear-btn">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            Clear
                        </a>
                    @endif
                </div>
            </div>

            <div class="category-strip" aria-label="Menu categories">
                <a href="{{ route('menu', array_merge(request()->except('category'), ['category' => 'all'])) }}"
                    class="category-chip {{ $activeCategory === 'all' || !$activeCategory ? 'active' : '' }}">
                    <i class="fa-solid fa-border-all" aria-hidden="true"></i>
                    All
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('menu', array_merge(request()->except('category'), ['category' => $category])) }}"
                        class="category-chip {{ $activeCategory === $category ? 'active' : '' }}">
                        <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </form>

        <div class="menu-meta">
            <span><strong>{{ $menus->count() }}</strong> {{ $menus->count() === 1 ? 'item' : 'items' }} available</span>
            @if ($activeCategory && $activeCategory !== 'all')
                <span>{{ $activeCategory }}</span>
            @endif
        </div>

        <section class="menu-list" aria-label="Menu items">
            @forelse ($menus as $menu)
                <article class="menu-card">
                    <div class="menu-info">
                        <span class="menu-category">{{ $menu->category ?? 'General' }}</span>
                        <div class="menu-title-row">
                            <h3 class="menu-title">{{ $menu->name }}</h3>
                            <span class="menu-price">Rs. {{ number_format($menu->price, 2) }}</span>
                        </div>
                        <div class="menu-details" aria-label="Item details">
                            <span class="detail-pill">
                                <i class="fa-solid fa-bowl-food" aria-hidden="true"></i>
                                Fresh
                            </span>
                            <span class="detail-pill">
                                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                                Quick add
                            </span>
                            <span class="detail-pill">
                                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                                {{ $menu->category ?? 'General' }}
                            </span>
                        </div>
                    </div>

                    <div class="menu-media">
                        <div class="menu-image">
                            @if ($menu->image)
                                <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}">
                            @else
                                <i class="fa-solid fa-bowl-food" aria-hidden="true"></i>
                            @endif
                        </div>
                        @if (isset($cartItems[$menu->id]))
                            <div class="quantity-selector" data-id="{{ $menu->id }}">
                                <button type="button" class="qty-btn dec" aria-label="Decrease quantity">-</button>
                                <span class="qty-value">{{ $cartItems[$menu->id] }}</span>
                                <button type="button" class="qty-btn inc" aria-label="Increase quantity">+</button>
                            </div>
                        @else
                            <button class="add-to-cart" data-id="{{ $menu->id }}">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                ADD
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-menu">
                    No menu items found.
                </div>
            @endforelse
        </section>
    </main>

    <a href="{{ route('cart') }}" class="floating-cart-btn {{ !empty($cartItems) ? 'show' : '' }}" id="floatingCartBtn" aria-label="Go to cart">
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
        $(function() {
            const floatingCartBtn = $('#floatingCartBtn');

            // Handle ADD to cart
            $(document).on('click', '.add-to-cart', function(e) {
                e.preventDefault();
                const btn = $(this);
                const menuId = btn.data('id');

                $.ajax({
                    url: "{{ route('cart.menuUpdate') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        menu_id: menuId,
                        quantity: 1
                    },
                    success: function(data) {
                        if (data.success) {
                            toastr.success(data.success);
                            
                            // Replace ADD button with quantity selector
                            const selectorHtml = `
                                <div class="quantity-selector" data-id="${menuId}">
                                    <button type="button" class="qty-btn dec" aria-label="Decrease quantity">-</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-btn inc" aria-label="Increase quantity">+</button>
                                </div>
                            `;
                            btn.replaceWith(selectorHtml);

                            if (data.cart_count > 0) {
                                floatingCartBtn.addClass('show');
                            }
                        } else if (data.error) {
                            toastr.error(data.error);
                        }
                    },
                    error: function() {
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            });

            // Handle quantity increase / decrease
            $(document).on('click', '.quantity-selector .qty-btn', function(e) {
                e.preventDefault();
                const btn = $(this);
                const container = btn.closest('.quantity-selector');
                const menuId = container.data('id');
                const qtySpan = container.find('.qty-value');
                let currentQty = parseInt(qtySpan.text(), 10) || 0;

                const isIncrease = btn.hasClass('inc');
                const newQty = isIncrease ? currentQty + 1 : currentQty - 1;

                if (newQty < 0) return;

                $.ajax({
                    url: "{{ route('cart.menuUpdate') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        menu_id: menuId,
                        quantity: newQty
                    },
                    success: function(data) {
                        if (data.success) {
                            if (newQty === 0) {
                                toastr.success(data.success);
                                // Replace quantity selector with ADD button
                                const addBtnHtml = `
                                    <button class="add-to-cart" data-id="${menuId}">
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                        ADD
                                    </button>
                                `;
                                container.replaceWith(addBtnHtml);
                            } else {
                                qtySpan.text(newQty);
                            }

                            if (data.cart_count > 0) {
                                floatingCartBtn.addClass('show');
                            } else {
                                floatingCartBtn.removeClass('show');
                            }
                        } else if (data.error) {
                            toastr.error(data.error);
                        }
                    },
                    error: function() {
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            });
        });
    </script>

@endsection
