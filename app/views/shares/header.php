<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-light: #fff0f5;
            --pink-100: #fce4ec;
            --pink-200: #f8bbd0;
            --pink-300: #f48fb1;
            --pink-400: #f06292;
            --pink-500: #e91e8c;
            --pink-700: #c2185b;
            --pink-900: #880e4f;
        }

        * { font-family: 'Nunito', sans-serif; }

        body {
            background: #fff5f8;
            background-image: radial-gradient(circle at 20% 20%, #fce4ec 0%, transparent 50%),
                              radial-gradient(circle at 80% 80%, #f8bbd0 0%, transparent 50%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, #e91e8c 0%, #f06292 60%, #f48fb1 100%) !important;
            box-shadow: 0 4px 20px rgba(233,30,140,0.35);
            padding: 0 24px;
            height: 60px;
        }
        .navbar-brand { font-weight: 900; font-size: 1.35rem; color: #fff !important; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px; }
        .nav-link { color: rgba(255,255,255,0.88) !important; font-weight: 600; font-size: 0.88rem; padding: 6px 16px !important; border-radius: 20px; transition: all 0.2s ease; }
        .nav-link:hover { background: rgba(255,255,255,0.18); color: #fff !important; }

        .btn { font-weight: 700; letter-spacing: 0.3px; transition: all 0.2s; }
        .btn-success { background: linear-gradient(135deg, var(--pink-400), var(--pink-500)) !important; border: none !important; border-radius: 25px; box-shadow: 0 4px 14px rgba(233,30,140,0.35); color: #fff !important; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(233,30,140,0.45) !important; }
        .btn-warning { background: #fff !important; border: 2px solid var(--pink-300) !important; border-radius: 20px; color: var(--pink-700) !important; }
        .btn-warning:hover { background: var(--pink-100) !important; border-color: var(--pink-400) !important; }
        .btn-danger { background: linear-gradient(135deg, #ef5350, #e53935) !important; border: none !important; border-radius: 20px; color: #fff !important; }
        .btn-secondary { background: #fff !important; border: 2px solid var(--pink-200) !important; border-radius: 20px; color: var(--pink-900) !important; }
        .btn-primary { background: linear-gradient(135deg, var(--pink-400), var(--pink-500)) !important; border: none !important; border-radius: 25px; color: #fff !important; box-shadow: 0 4px 14px rgba(233,30,140,0.35); }
        .btn-primary:hover { transform: translateY(-2px); }

        .card { border: none !important; border-radius: 18px !important; box-shadow: 0 2px 16px rgba(233,30,140,0.08) !important; overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; background: #fff; }
        .card:hover { box-shadow: 0 8px 28px rgba(233,30,140,0.15) !important; transform: translateY(-2px); }
        .card-header { border-bottom: none !important; font-weight: 800; font-size: 1.05rem; }
        .card-header.bg-success, .card-header.bg-primary { background: linear-gradient(135deg, var(--pink-400), var(--pink-500)) !important; color: #fff; }
        .card-header.bg-warning { background: linear-gradient(135deg, var(--pink-200), var(--pink-300)) !important; color: var(--pink-900) !important; }
        .card-footer { border-top: 1px solid var(--pink-100) !important; background: #fafafa !important; }
        .card-img-top { transition: transform 0.3s; }
        .card:hover .card-img-top { transform: scale(1.03); }

        .table { border-radius: 14px; overflow: hidden; background: #fff; }
        .table thead th { background: linear-gradient(90deg, var(--pink-100), var(--pink-200)); color: var(--pink-900); font-weight: 800; border: none; padding: 14px 16px; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
        .table tbody td { padding: 14px 16px; vertical-align: middle; border-color: #fff5f8; }
        .table tbody tr:hover { background-color: var(--pink-light); }

        .badge-info { background: linear-gradient(135deg, var(--pink-300), var(--pink-400)) !important; border-radius: 20px; padding: 5px 14px; font-size: 0.78rem; font-weight: 700; }

        .alert-danger { background: var(--pink-100); border: 1px solid var(--pink-300); color: var(--pink-900); border-radius: 14px; }
        .alert-info   { background: var(--pink-100); border: 1px solid var(--pink-300); color: var(--pink-900); border-radius: 14px; }

        .form-control { border-radius: 12px; border: 2px solid #f5d0e0; padding: 10px 16px; font-size: 0.95rem; }
        .form-control:focus { border-color: var(--pink-400) !important; box-shadow: 0 0 0 0.2rem rgba(240,98,146,0.2) !important; }
        label { font-weight: 700; color: var(--pink-900); font-size: 0.9rem; margin-bottom: 6px; }

        h1, h2 { color: var(--pink-900); font-weight: 900; }
        h3, h4, h5 { color: var(--pink-900); font-weight: 800; }
        .text-danger { color: var(--pink-500) !important; }
        .text-muted { color: #b07090 !important; }

        .page-header { background: linear-gradient(135deg, #fff, var(--pink-100)); border-radius: 18px; padding: 20px 28px; margin-bottom: 24px; border-left: 5px solid var(--pink-400); box-shadow: 0 2px 12px rgba(233,30,140,0.08); display: flex; align-items: center; justify-content: space-between; }
        .page-header h2 { margin: 0; font-size: 1.5rem; }

        .shadow-sm { box-shadow: 0 4px 15px rgba(233,30,140,0.1) !important; }
        .shadow-lg { box-shadow: 0 8px 30px rgba(233,30,140,0.15) !important; }
        .list-group-item { border-color: var(--pink-100); margin-bottom: 8px; border-radius: 12px !important; }
        .price-tag { color: var(--pink-500); font-weight: 900; font-size: 1.1rem; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--pink-100); }
        ::-webkit-scrollbar-thumb { background: var(--pink-300); border-radius: 10px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="/webbanhang/Product">
        <i class="fas fa-heart mr-2"></i>WebBanHang
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-2">
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product">
                    <i class="fas fa-box mr-1"></i>Sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product/add">
                    <i class="fas fa-plus-circle mr-1"></i>Thêm sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Category">
                    <i class="fas fa-tags mr-1"></i>Danh mục
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Category/add">
                    <i class="fas fa-folder-plus mr-1"></i>Thêm danh mục
                </a>
            </li>
        </ul>
    </div>
</nav>
<div class="container mt-4">