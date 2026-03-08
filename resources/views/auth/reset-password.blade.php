<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password – Sistem Produksi Bordir</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root {
      --green-dark: #1a3a2a; --green-mid: #2d6a4f; --green-light: #52b788;
      --green-soft: #b7e4c7; --green-pale: #d8f3dc; --cream: #f8f4ef;
      --text: #1c2b22; --text-muted: #5a7a68; --white: #ffffff;
      --shadow-lg: 0 12px 48px rgba(26, 58, 42, 0.18);
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--cream); color: var(--text);
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
    }
    .login-container { width: 100%; max-width: 420px; padding: 20px; }
    .card {
      background: var(--white); border-radius: 20px; padding: 40px 32px;
      box-shadow: var(--shadow-lg); position: relative; overflow: hidden;
    }
    .card::before {
      content: ''; position: absolute; top: -100px; right: -100px;
      width: 250px; height: 250px; border-radius: 50%;
      background: rgba(82, 183, 136, 0.08); z-index: 0;
    }
    .logo-container { text-align: center; margin-bottom: 28px; position: relative; z-index: 1; }
    .brand { font-family: 'DM Serif Display', serif; font-size: 26px; color: var(--green-dark); line-height: 1.2; }
    .sub { font-size: 12px; color: var(--text-muted); margin-top: 6px; letter-spacing: 1px; text-transform: uppercase; font-weight: 600; }
    .desc { font-size: 13px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.6; position: relative; z-index: 1; text-align: center; }
    .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; position: relative; z-index: 1; }
    label { font-size: 13px; font-weight: 600; color: var(--green-dark); }
    input {
      border: 1.5px solid #d4e8dc; border-radius: 10px; padding: 12px 14px;
      font-size: 14px; font-family: inherit; color: var(--text);
      background: var(--cream); outline: none; transition: all 0.2s;
    }
    input:focus { border-color: var(--green-light); background: var(--white); box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15); }
    .btn {
      width: 100%; padding: 14px 24px; border-radius: 10px; border: none;
      cursor: pointer; font-family: inherit; font-weight: 700; font-size: 15px;
      transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      position: relative; z-index: 1;
    }
    .btn-primary {
      background: var(--green-mid); color: var(--white);
      box-shadow: 0 4px 14px rgba(45, 106, 79, 0.35);
    }
    .btn-primary:hover { background: var(--green-dark); transform: translateY(-1px); }
    .alert-error {
      background: #fde8e8; border: 1px solid #f9bcbc; color: #9b1c1c;
      padding: 12px 16px; border-radius: 10px; font-size: 13px;
      margin-bottom: 20px; position: relative; z-index: 1;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="card">
      <div class="logo-container">
        <div class="brand">Ryan Bordir<br>Komputer</div>
        <div class="sub">Setel Ulang Password</div>
      </div>

      <p class="desc">Silakan masukkan password baru Anda di bawah ini.</p>

      @if($errors->any())
        <div class="alert-error">
          @foreach($errors->all() as $error){{ $error }}<br>@endforeach
        </div>
      @endif

      <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" value="{{ $email ?? old('email') }}" required autofocus placeholder="admin@example.com">
        </div>

        <div class="form-group">
          <label>Password Baru</label>
          <input type="password" name="password" required placeholder="••••••••">
        </div>

        <div class="form-group">
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary">🔐 Simpan Password Baru</button>
      </form>
    </div>
  </div>
</body>
</html>
