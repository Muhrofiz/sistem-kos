<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Kita — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd 0%, #6ea8fe 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-wrapper { width: 100%; max-width: 440px; padding: 1rem; }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
        }
        .brand-icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.6rem;
            margin: 0 auto 1rem;
        }
        .brand-title { font-size: 1.5rem; font-weight: 700; color: #1e293b; }
        .brand-sub { color: #94a3b8; font-size: .88rem; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e3e8f0;
            padding: .65rem 1rem;
            font-size: .9rem;
            transition: all .2s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 1.5px solid #e3e8f0;
            border-right: none;
            background: #f8fafc;
            color: #94a3b8;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; border-left: none; }
        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            border: none; color: white;
            border-radius: 10px;
            padding: .75rem;
            font-weight: 600;
            font-size: .95rem;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; color: white; }
        .form-label { font-weight: 600; font-size: .83rem; color: #374151; }
        .alert { border-radius: 10px; font-size: .85rem; border: none; }
        .alert-danger { background: #fef2f2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>