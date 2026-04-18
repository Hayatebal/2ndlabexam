<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 50px auto; text-align: center; }
        h1 { color: #28a745; font-size: 48px; margin-bottom: 20px; }
        p { color: #666; font-size: 18px; margin-bottom: 30px; }
        .btn { display: inline-block; padding: 15px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin: 10px; font-size: 16px; }
        .btn:hover { background: #218838; }
        .btn-outline { background: transparent; border: 2px solid #28a745; color: #28a745; }
        .btn-outline:hover { background: #28a745; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>?? Rice Shop</h1>
        <p>Welcome to the Rice Selling Management System</p>
        
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="btn">Go to Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
                @endif
            @endauth
        @endif
    </div>
</body>
</html>
