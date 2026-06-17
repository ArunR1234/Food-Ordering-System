<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        body {
            background: radial-gradient(circle at top left, #111 0%, #000 80%);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Open Sans', sans-serif;
            margin: 0;
            padding: 24px 16px;
        }

        .box {
            background: rgba(255, 255, 255, 0.05);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 183, 3, 0.2);
            width: min(340px, 100%);
        }

        h2 {
            color: #ffb703;
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Great Vibes', cursive;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .btn {
            width: 100%;
            background: linear-gradient(45deg, #ffb703, #e0a106);
            border: none;
            padding: 10px;
            border-radius: 6px;
            color: #000;
            font-weight: 600;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #ffb703;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .box {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Reset Password</h2>

        <form action="{{ route('forgotpost') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Enter your email" >
            <input type="password" name="password" placeholder="New password" >
            <input type="password" name="password_confirmation" placeholder="Confirm password">
            <button type="submit" class="btn">Update Password</button>
            <a href="{{ route('login') }}">Back to Login</a>
        </form>
    </div>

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
</body>

</html>
