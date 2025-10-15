<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lab 8 - Laravel</title>
    
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #fafafa; }
        header {
            background-color: #333;
            color: white;
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 0.5px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            margin: 40px;
        }
        table { border-collapse: collapse; width: 100%; background-color: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        h2 { margin-bottom: 20px; }

        
    </style>
</head>
<body>
    <header>
        <h1>Lab 8 - Laravel</h1>
        <nav>
            <a href="{{ url('/') }}">Trang chủ</a>
            <a href="{{ url('/products') }}">Sản phẩm</a>
            <a href="{{ url('/students') }}">Students</a>
            <a href="{{ url('/reports') }}">Báo cáo</a>
        </nav>
    </header>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
