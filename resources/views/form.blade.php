<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Request & Response</title>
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
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="20" fill="rgba(255,255,255,0.05)"/><circle cx="80" cy="80" r="30" fill="rgba(255,255,255,0.03)"/></svg>');
            pointer-events: none;
            z-index: -1;
        }
        
        .container {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.3);
            max-width: 550px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header-icon {
            font-size: 3em;
            color: #667eea;
            margin-bottom: 15px;
            animation: bounce 1s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            color: #999;
            font-size: 0.95em;
            font-weight: 500;
        }
        
        .form-group {
            margin-bottom: 25px;
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        
        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            color: #667eea;
            font-size: 1.1em;
            pointer-events: none;
        }
        
        input, textarea {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            font-size: 1em;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        input:valid {
            border-color: #4caf50;
        }
        
        input:invalid:not(:placeholder-shown) {
            border-color: #f44336;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        button.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 10px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .response {
            margin-top: 30px;
            padding: 20px;
            border-radius: 10px;
            display: none;
            animation: slideDown 0.4s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .response.show {
            display: block;
        }
        
        .response.success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .response.error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .response-header {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        
        .response-icon {
            font-size: 1.3em;
        }
        
        .response-content {
            background: rgba(255,255,255,0.5);
            padding: 12px;
            border-radius: 6px;
            font-size: 0.9em;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            line-height: 1.5;
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .back-link a:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 1.5em;
            }
            
            .header-icon {
                font-size: 2.2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <h1>Form Validation</h1>
            <p class="subtitle">Request & Response dengan Validasi Data</p>
        </div>
        
        <form id="form" method="POST" action="/validate">
            @csrf
            
            <div class="form-group">
                <label for="name">
                    <i class="fas fa-user"></i> Nama Lengkap
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="Masukkan nama lengkap Anda"
                        required
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="nama@email.com"
                        required
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="age">
                    <i class="fas fa-birthday-cake"></i> Umur
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-birthday-cake input-icon"></i>
                    <input 
                        type="number" 
                        id="age" 
                        name="age" 
                        placeholder="Masukkan umur Anda"
                        min="1"
                        max="120"
                        required
                    >
                </div>
            </div>
            
            <button type="submit">
                <i class="fas fa-paper-plane"></i>
                Kirim Data
            </button>
        </form>
        
        <div id="response" class="response">
            <div class="response-header">
                <span class="response-icon"></span>
                <span class="response-message"></span>
            </div>
            <div class="response-content"></div>
        </div>
        
        <div class="back-link">
            <a href="/">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Home
            </a>
        </div>
    </div>
    
    <script>
        document.getElementById('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = document.querySelector('button[type="submit"]');
            button.classList.add('loading');
            button.disabled = true;
            
            const formData = new FormData(this);
            
            setTimeout(() => {
                fetch('/validate', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    const responseDiv = document.getElementById('response');
                    const messageSpan = responseDiv.querySelector('.response-message');
                    const contentDiv = responseDiv.querySelector('.response-content');
                    const iconSpan = responseDiv.querySelector('.response-icon');
                    
                    if (response.ok) {
                        responseDiv.className = 'response show success';
                        iconSpan.innerHTML = '<i class="fas fa-check-circle"></i>';
                        messageSpan.textContent = '✓ Validasi Berhasil!';
                        return response.json();
                    } else {
                        responseDiv.className = 'response show error';
                        iconSpan.innerHTML = '<i class="fas fa-exclamation-circle"></i>';
                        messageSpan.textContent = '✗ Validasi Gagal!';
                        return response.json().then(data => {
                            throw data;
                        });
                    }
                })
                .then(data => {
                    const contentDiv = document.getElementById('response').querySelector('.response-content');
                    contentDiv.innerHTML = '<strong>Data yang diterima:</strong><br><br>' + 
                        JSON.stringify(data.validated_data, null, 2).replace(/[{}"]/g, '');
                })
                .catch(error => {
                    const contentDiv = document.getElementById('response').querySelector('.response-content');
                    contentDiv.innerHTML = '<strong>Error:</strong><br><br>' + 
                        JSON.stringify(error, null, 2);
                })
                .finally(() => {
                    button.classList.remove('loading');
                    button.disabled = false;
                });
            }, 500);
        });
        
        // Real-time validation styling
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.checkValidity()) {
                    this.style.borderColor = '#4caf50';
                }
            });
        });
    </script>
</body>
</html>
