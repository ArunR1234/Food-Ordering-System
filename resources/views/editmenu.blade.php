@extends('admintemplate')
@section('title', 'Edit Menu')

@section('content')
    <style>
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            background: #111;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 12px rgba(255, 215, 0, 0.2);
            color: #e0e0e0;
        }

        h2 {
            color: #FFD700;
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Open Sans', sans-serif;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            background: #222;
            color: #fff;
        }

        img.menu-img-preview {
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #FFD700;
        }

        .btn-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        button.update-btn {
            padding: 12px 25px;
            border-radius: 25px;
            border: none;
            background: #FFD700;
            color: #111;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button.update-btn:hover {
            background: #e6b347;
            box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
        }

        a.back-btn {
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            background: #555;
            color: #fff;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }

        a.back-btn:hover {
            background: #777;
            box-shadow: 0 2px 8px rgba(255, 255, 255, 0.2);
        }
    </style>

    <div class="form-container">
        <h2>Edit Menu</h2>
        <form action="{{ route('menuupdate', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Menu Name</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" required>

            @php
                $categoryOptions = ['General', 'Starters', 'Main Course', 'Biryani', 'Pizza', 'Burger', 'Desserts', 'Drinks', 'Specials'];
                $currentCategory = old('category', $menu->category ?? 'General');
                if ($currentCategory && !in_array($currentCategory, $categoryOptions, true)) {
                    $categoryOptions[] = $currentCategory;
                }
            @endphp

            <label>Category</label>
            <select name="category" required>
                <option value="">Select category</option>
                @foreach ($categoryOptions as $category)
                    <option value="{{ $category }}" @selected($currentCategory === $category)>{{ $category }}</option>
                @endforeach
            </select>

            <label>Price (₹)</label>
            <input type="number" name="price" value="{{ old('price', $menu->price) }}" step="0.01" min="1" required>

            <label>Menu Image</label>
            @if ($menu->image)
                <img src="{{ asset($menu->image) }}" width="80" class="menu-img-preview">
            @endif
            <input type="file" name="image" accept="image/*">

            <div class="btn-container">
                <button type="submit" class="update-btn">Update Menu</button>
                <a href="{{ route('menulist') }}" class="back-btn">Back</a>
            </div>
        </form>
    </div>

    <script>
        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif
        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        @foreach ($errors->all() as $error)
            toastr.error(@json($error));
        @endforeach
    </script>
@endsection
