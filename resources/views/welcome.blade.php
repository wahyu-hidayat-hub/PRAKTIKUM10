<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Filament</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: move 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        
        @keyframes move {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 70px 50px;
            border-radius: 30px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.3);
            max-width: 700px;
            width: 100%;
            animation: slideUp 0.8s ease-out;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo {
            font-size: 4em;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        h1 {
            color: #333;
            margin-bottom: 15px;
            font-size: 3em;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            letter-spacing: -1px;
        }
        
        p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 40px;
            font-size: 1.15em;
            font-weight: 500;
        }
        
        .links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            justify-content: center;
        }
        
        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1em;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s ease;
            z-index: -1;
        }
        
        a:hover::before {
            left: 100%;
        }
        
        a:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }
        
        a:active {
            transform: translateY(-2px);
        }
        
        a.secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }
        
        a.secondary:hover {
            background: #667eea;
            color: white;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 50px;
            padding-top: 40px;
            border-top: 2px solid #f0f0f0;
        }
        
        .feature {
            padding: 20px;
            background: #f8f9ff;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .feature:hover {
            background: #667eea;
            color: white;
            transform: translateY(-10px);
        }
        
        .feature-icon {
            font-size: 2em;
            margin-bottom: 10px;
            color: #667eea;
        }
        
        .feature:hover .feature-icon {
            color: white;
        }
        
        .feature-name {
            font-weight: 700;
            font-size: 0.95em;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 40px 25px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            p {
                font-size: 1em;
            }
            
            .links {
                grid-template-columns: 1fr;
            }
            
            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-shopping-bag"></i>
        </div>
        
        <h1>E-Commerce Filament</h1>
        <p>Platform e-commerce modern dengan Admin Panel Filament yang powerful</p>
        
        <div class="links">
            <a href="/admin">
                <i class="fas fa-tachometer-alt"></i>
                Admin Panel
            </a>
            <a href="/products" class="secondary">
                <i class="fas fa-box"></i>
                Daftar Produk
            </a>
            <a href="/categories" class="secondary">
                <i class="fas fa-list"></i>
                Daftar Kategori
            </a>
            <a href="/form" class="secondary">
                <i class="fas fa-edit"></i>
                Form & Validation
            </a>
        </div>
        
        <div class="feature-grid">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="feature-name">Fast</div>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="feature-name">Secure</div>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="feature-name">Responsive</div>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="feature-name">Flexible</div>
            </div>
        </div>
    </div>
</body>
</html>
