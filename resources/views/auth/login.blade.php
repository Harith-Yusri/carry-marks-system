<!DOCTYPE html>
<html>
<head>
  <title>UiTM Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    /* Custom styling to match the blue theme */
    .form-check-input:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }
  </style>
</head>
<body style="background-image: url('{{ asset('images/login-bg.png') }}'); background-size: cover; background-position: center; background-attachment: fixed; height: 100vh; display: flex; align-items: center; justify-content: center;">
  <div class="card shadow" style="width: 400px; border-radius: 15px; overflow: hidden; border: none; background-color: rgba(255, 255, 255, 0.95);">
    <div class="card-header text-center text-white p-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
      <h4>UiTM Carry Marks</h4>
      <p class="mb-0" style="font-size: 0.9rem; color: #dbeafe;">Secure Login Portal</p>
    </div>
    <div class="card-body p-4">
      @if(session('error'))
        <div class="alert alert-danger">
          {{ session('error') }}
        </div>
      @endif
      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
      @endif
      <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold" style="color: #1e3a8a;">Staff/Student ID</label>
            <input type="text" class="form-control" name="id_number" value="{{ old('id_number') }}" required placeholder="Example: 101010 or 2025136501">
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold" style="color: #1e3a8a;">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background-color: #2563eb; border-radius: 8px;">Login</button>
      </form>
    </div>
  </div>
</body>
</html>