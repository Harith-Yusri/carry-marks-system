<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>UiTM Carry Marks</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f0f7ff; }
    .main-header { border-bottom: none !important; box-shadow: 0 4px 12px rgba(30, 64, 175, 0.05); background: #ffffff; }
    .navbar-nav .nav-link { color: #1e3a8a !important; font-weight: 500; }
    .main-sidebar { background: linear-gradient(180deg, #1e3a8a 0%, #172554 100%) !important; box-shadow: 4px 0 15px rgba(30, 64, 175, 0.15) !important; }
    .brand-link { border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important; color: #dbeafe !important; font-weight: 700; text-transform: uppercase; }
    .nav-pills .nav-link { color: #e0f2fe !important; border-radius: 10px !important; margin-bottom: 5px; }
    .nav-pills .nav-link.active { background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%) !important; color: #ffffff !important; border: none; }
    .content-wrapper { background-color: #f0f7ff !important; padding: 2rem !important; }
    .main-footer { background-color: #ffffff; border-top: 1px solid #dbeafe; color: #2563eb; padding: 1rem; text-align: center; }
    .table-clean thead { background-color: #eef4ff; }
    .table-clean th, .table-clean td { border-top: none; vertical-align: middle; }
    .table-clean tbody tr:hover { background-color: #f8fbff; }
    .table-clean .form-control-sm { min-width: 80px; border-radius: 0.75rem; }
    .table-clean .badge-pill { font-size: 0.9rem; padding: 0.45rem 0.85rem; }
    .page-heading { color: #1e3a8a; font-weight: 700; }
    .page-subtitle { color: #64748b; }
    .sticky-actions {
      position: sticky;
      bottom: 0;
      background: #ffffff;
      padding: 1rem 0;
      border-top: 1px solid rgba(15, 23, 42, 0.08);
      z-index: 10;
    }
    .sticky-actions .btn + .btn {
      margin-left: 0.75rem;
    }
    @media (max-width: 768px) {
      .table-clean th, .table-clean td { font-size: 0.92rem; }
      .sticky-actions {
        padding: 0.85rem 0.5rem;
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
    </ul>
    <ul class="navbar-nav ml-auto align-items-center">
      <li class="nav-item mr-3">
        <span class="text-secondary" style="font-weight: 600;">{{ auth()->user()->name ?? 'Guest' }}</span>
      </li>
      <li class="nav-item">
        <a class="nav-link text-secondary" href="{{ route('dashboard') }}"><i class="fas fa-user-circle fa-lg"></i></a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link text-center">UiTM Carry Marks</a>
    <div class="sidebar">
      <nav class="mt-4">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a>
          </li>
          @if(auth()->check() && auth()->user()->role === 'Lecturer')
          <li class="nav-item">
            <a href="{{ route('grades') }}" class="nav-link {{ request()->routeIs('grades') ? 'active' : '' }}"><i class="nav-icon fas fa-graduation-cap"></i><p>Grades</p></a>
          </li>
          <li class="nav-item">
            <a href="{{ route('assessment') }}" class="nav-link {{ request()->routeIs('assessment') ? 'active' : '' }}"><i class="nav-icon fas fa-tasks"></i><p>Assessment</p></a>
          </li>
          @else
          <li class="nav-item">
            <a href="{{ route('my.mark') }}" class="nav-link {{ request()->routeIs('my.mark') ? 'active' : '' }}"><i class="nav-icon fas fa-graduation-cap"></i><p>My Mark</p></a>
          </li>
          @endif
          <li class="nav-item">
            <a href="#" data-toggle="modal" data-target="#logoutModal" class="nav-link text-danger"><i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p></a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    @yield('content')
  </div>

  <footer class="main-footer"><strong>Copyright &copy; 2026 UiTM Carry Marks</strong></footer>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 rounded-lg" style="border-radius: 18px;">
      <div class="modal-header bg-primary text-white border-0 rounded-top" style="border-radius: 18px 18px 0 0;">
        <h5 class="modal-title" id="logoutModalLabel"><i class="fas fa-sign-out-alt mr-2"></i>Logout Confirmation</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to logout? You'll need to login again to access your account.</p>
      </div>
      <div class="modal-footer border-top bg-light" style="border-radius: 0 0 18px 18px;">
        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-danger">Logout</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
