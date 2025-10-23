<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Manajemen Mahasiswa</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    :root {
      --pink-primary: #e91e63;
      --pink-dark: #c2185b;
      --pink-light: #f8bbd0;
      --pink-lighter: #fce4ec;
      --pink-accent: #ff4081;
    }

    body {
      background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
      min-height: 100vh;
    }

    /* Navbar Styling */
    .navbar {
      background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%) !important;
      box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
      border-bottom: 3px solid var(--pink-accent);
    }

    .navbar-brand {
      font-size: 1.5rem;
      letter-spacing: 0.5px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
    }

    .nav-link {
      position: relative;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: white;
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .nav-link:hover {
      color: var(--pink-lighter) !important;
    }

    /* Container & Cards */
    .container {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 10px 40px rgba(233, 30, 99, 0.2);
      margin-top: 2rem;
      margin-bottom: 2rem;
    }

    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-dark) 100%);
      border: none;
      border-radius: 25px;
      padding: 10px 30px;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
      background: linear-gradient(135deg, var(--pink-dark) 0%, var(--pink-primary) 100%);
    }

    .btn-secondary {
      background: var(--pink-light);
      color: var(--pink-dark);
      border: 2px solid var(--pink-primary);
      border-radius: 25px;
      padding: 10px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-secondary:hover {
      background: var(--pink-primary);
      color: white;
      transform: translateY(-2px);
    }

    .btn-danger {
      background: #d81b60;
      border: none;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .btn-danger:hover {
      background: #ad1457;
      transform: translateY(-2px);
    }

    /* Forms */
    .form-control, .form-select {
      border: 2px solid var(--pink-light);
      border-radius: 15px;
      padding: 12px 20px;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--pink-primary);
      box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
    }

    .form-label {
      color: var(--pink-dark);
      font-weight: 600;
      margin-bottom: 8px;
    }

    /* Tables */
    .table {
      border-radius: 15px;
      overflow: hidden;
    }

    .table thead {
      background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-dark) 100%);
      color: white;
    }

    .table thead th {
      border: none;
      padding: 15px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background-color: var(--pink-lighter);
      transform: scale(1.01);
    }

    .table tbody td {
      padding: 15px;
      vertical-align: middle;
      border-bottom: 1px solid var(--pink-light);
    }

    /* Cards */
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(233, 30, 99, 0.15);
      transition: all 0.3s ease;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(233, 30, 99, 0.25);
    }

    .card-header {
      background: linear-gradient(135deg, var(--pink-primary) 0%, var(--pink-dark) 100%);
      color: white;
      border: none;
      padding: 20px;
      font-weight: 600;
      font-size: 1.2rem;
    }

    /* Alerts */
    .alert {
      border-radius: 15px;
      border: none;
      padding: 15px 20px;
    }

    .alert-success {
      background-color: #c8e6c9;
      color: #2e7d32;
    }

    .alert-danger {
      background-color: #ffcdd2;
      color: #c62828;
    }

    .alert-info {
      background-color: var(--pink-lighter);
      color: var(--pink-dark);
    }

    /* Badges */
    .badge {
      border-radius: 20px;
      padding: 8px 15px;
      font-weight: 600;
    }

    .badge-primary {
      background: var(--pink-primary);
    }

    /* Footer */
    footer {
      background: rgba(255, 255, 255, 0.8);
      border-radius: 20px 20px 0 0;
      color: var(--pink-dark);
      font-weight: 500;
      backdrop-filter: blur(10px);
    }

    /* Pagination */
    .pagination {
      gap: 10px;
    }

    .page-link {
      border: 2px solid var(--pink-light);
      color: var(--pink-primary);
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .page-link:hover {
      background: var(--pink-primary);
      color: white;
      border-color: var(--pink-primary);
    }

    .page-item.active .page-link {
      background: var(--pink-primary);
      border-color: var(--pink-primary);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--pink-lighter);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--pink-primary);
      border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--pink-dark);
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .container {
      animation: fadeIn 0.5s ease;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="{{ route('mahasiswas.index') }}">
      🎓 Manajemen Mahasiswa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="{{ route('mahasiswas.index') }}" class="nav-link text-white">📚 Mahasiswa</a>
        </li>
        <li class="nav-item">
          <a href="{{ route('prodis.index') }}" class="nav-link text-white">🏛️ Prodi</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  @yield('content')
</div>

<footer class="text-center py-4 mt-5">
  <p class="mb-0">© {{ date('Y') }} Sistem Manajemen Mahasiswa</p>
  <small>Dibuat dengan 💖 untuk pendidikan</small>
</footer>

</body>
</html>
