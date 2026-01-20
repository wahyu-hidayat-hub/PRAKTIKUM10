<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        
        .navbar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .navbar-title {
            font-size: 1.5em;
            font-weight: 700;
            color: #333;
        }
        
        .navbar-links {
            display: flex;
            gap: 15px;
        }
        
        .navbar-links a {
            padding: 10px 20px;
            background: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .navbar-links a:hover {
            background: #667eea;
            color: white;
        }
        
        .navbar-links a.active {
            background: #667eea;
            color: white;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            color: #333;
            font-size: 2em;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-icon {
            font-size: 2.5em;
            color: #667eea;
        }
        
        .btn-primary {
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .table-scroll {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            font-weight: 700;
        }
        
        th {
            padding: 18px;
            text-align: left;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 16px 18px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
        }
        
        tbody tr {
            transition: all 0.3s;
        }
        
        tbody tr:hover {
            background: #f8f9ff;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .id-badge {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .stok-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .stok-badge.tinggi {
            background: #d4edda;
            color: #155724;
        }
        
        .stok-badge.sedang {
            background: #fff3cd;
            color: #856404;
        }
        
        .stok-badge.rendah {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-edit {
            background: #4caf50;
            color: white;
        }
        
        .btn-edit:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
        }
        
        .btn-delete:hover {
            background: #da190b;
            transform: translateY(-2px);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #999;
        }
        
        .empty-state-icon {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .back-link a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .back-link a:hover {
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">E-Commerce Admin</div>
        <div class="navbar-links">
            <a href="/">Home</a>
            <a href="/products" class="active">Produk</a>
            <a href="/categories">Kategori</a>
            <a href="/form">Form</a>
        </div>
    </div>
    
    <div class="container">
        <div class="header">
            <h1>
                <span class="header-icon">
                    <i class="fas fa-box"></i>
                </span>
                Daftar Produk
            </h1>
            <button class="btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Produk
            </button>
        </div>
        
        <div class="table-container">
            @if(count($products) > 0)
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        <span class="id-badge">#{{ $product['id'] }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $product['nama'] }}</strong>
                                    </td>
                                    <td>{{ $product['deskripsi'] }}</td>
                                    <td><strong>{{ $product['harga'] }}</strong></td>
                                    <td>
                                        @php
                                            $stok = $product['stok'];
                                            $status = $stok > 30 ? 'tinggi' : ($stok > 10 ? 'sedang' : 'rendah');
                                        @endphp
                                        <span class="stok-badge {{ $status }}">{{ $stok }} unit</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </button>
                                            <button class="btn-delete">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3>Tidak ada produk</h3>
                    <p>Silakan tambahkan produk terlebih dahulu</p>
                </div>
            @endif
        </div>
        
        <div class="back-link">
            <a href="/">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Home
            </a>
        </div>
    </div>
</body>
</html>
