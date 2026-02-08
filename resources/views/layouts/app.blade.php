<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(45deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: #fff;
            font-family: 'Inter', sans-serif;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Improved Form Elements */
        .form-control {
            background: rgba(255, 255, 255, 0.07) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 12px;
            padding: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: #00d2ff !important;
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.3);
        }

        /* Fixed Radio Button Text Color to White */
        .gender-toggle input[type="radio"] { display: none; }
        .gender-toggle label {
            padding: 10px 25px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            margin-right: 5px;
            color: white; /* Changed from black/default */
        }
        .gender-toggle input[type="radio"]:checked + label {
            background: #00d2ff;
            color: #000; /* Text turns dark only when background is bright cyan for contrast */
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.5);
        }

        .table { --bs-table-bg: transparent; color: white !important; }
        .table thead th { 
            background: rgba(255, 255, 255, 0.1); 
            border: none; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            letter-spacing: 1px;
            padding: 15px;
        }
        .table tbody tr { border-bottom: 1px solid rgba(255, 255, 255, 0.05); transition: 0.2s; }
        .table tbody tr:hover { background: rgba(255, 255, 255, 0.05); }

        .btn-glass {
            background: linear-gradient(90deg, #00d2ff 0%, #3a7bd5 100%);
            border: none; color: white; font-weight: 600;
            border-radius: 12px; transition: 0.3s;
        }
        .btn-glass:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4); color: white; }
    </style>
</head>
<body>
    <div class="container py-5">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm text-center mb-4" style="background: rgba(40, 167, 69, 0.2); color: #2ecc71;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="background: rgba(220, 53, 69, 0.2); color: #e74c3c;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>