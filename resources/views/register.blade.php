<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SIGAP.ID — Register/Login</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --sigap-red: #e53935; /* Merah utama */
      --sigap-dark: #111827; /* Hitam gelap */
      --sigap-light: #f9fafb; /* Background abu terang */
      --sigap-gray: #6b7280; /* Abu teks */
    }
    
    /* Gaya untuk halaman login */
    .login-container {
      display: flex;
      width: 850px;
      height: 500px;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .login-left {
      flex: 1;
      background: linear-gradient(to bottom right, #d70000, #8a0000);
      color: white;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    
    .login-left::before {
      content: '';
      position: absolute;
      top: -70px;
      right: -70px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
    }
    
    .login-left::after {
      content: '';
      position: absolute;
      bottom: -80px;
      left: -80px;
      width: 250px;
      height: 250px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
    }
    
    .logo {
      margin-bottom: 30px;
      position: relative;
      z-index: 2;
    }
    
    .logo h1 {
      font-size: 28px;
      font-weight: 700;
    }
    
    .logo span {
      color: #ffcccb;
    }
    
    .welcome-text {
      margin-bottom: 20px;
      position: relative;
      z-index: 2;
    }
    
    .welcome-text h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 10px;
    }
    
    .welcome-text p {
      font-size: 14px;
      opacity: 0.9;
    }
    
    .login-right {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .login-header {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .login-header h2 {
      color: #d70000;
      font-size: 24px;
      font-weight: 600;
    }
    
    .login-header p {
      color: #666;
      font-size: 14px;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      color: #333;
      font-weight: 500;
    }
    
    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
      transition: all 0.3s;
    }
    
    .form-control:focus {
      outline: none;
      border-color: #d70000;
      box-shadow: 0 0 0 2px rgba(215, 0, 0, 0.2);
    }
    
    .btn-login {
      width: 100%;
      padding: 12px;
      background-color: #d70000;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    
    .btn-login:hover {
      background-color: #b50000;
    }
    
    .login-footer {
      text-align: center;
      margin-top: 20px;
    }
    
    .login-footer p {
      font-size: 14px;
      color: #666;
    }
    
    .login-footer a {
      color: #d70000;
      text-decoration: none;
      font-weight: 500;
    }
    
    .login-footer a:hover {
      text-decoration: underline;
    }
    
    @media (max-width: 900px) {
      .login-container {
        flex-direction: column;
        width: 90%;
        height: auto;
      }
      
      .login-left, .login-right {
        padding: 30px;
      }
      
      .login-left {
        order: 2;
      }
      
      .login-right {
        order: 1;
      }
    }
    
    /* Sembunyikan halaman login secara default */
    #loginPage {
      display: none;
    }
  </style>
</head>
<body class="min-h-screen bg-[var(--sigap-light)] flex items-center justify-center px-4">
  <!-- Halaman Register -->
  <main id="registerPage" class="max-w-md w-full">
    <section class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
      <div class="p-6">
        <!-- Header / Logo -->
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-xl bg-[var(--sigap-red)] flex items-center justify-center">
            <span class="text-white font-bold text-sm tracking-wide">SIGAP</span>
          </div>
          <div>
            <h1 class="text-xl font-semibold text-[var(--sigap-dark)]">Daftar Akun</h1>
            <p class="text-sm text-[var(--sigap-gray)]">Akses semua fitur SIGAP.ID</p>
          </div>
        </div>

        <!-- Form -->
        <form id="registerForm" class="mt-6 space-y-4" novalidate>
          <div>
            <label for="fullname" class="block text-sm font-medium text-[var(--sigap-dark)]">Nama lengkap</label>
            <input id="fullname" name="fullname" required type="text" placeholder="Nama Anda"
              class="mt-1 block w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--sigap-red)]" />
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-[var(--sigap-dark)]">Email</label>
            <input id="email" name="email" required type="email" placeholder="contoh@email.com"
              class="mt-1 block w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--sigap-red)]" />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-[var(--sigap-dark)]">Password</label>
            <input id="password" name="password" required type="password" placeholder="Minimal 6 karakter"
              class="mt-1 block w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--sigap-red)]" />
          </div>

          <div>
            <label for="confirm" class="block text-sm font-medium text-[var(--sigap-dark)]">Konfirmasi Password</label>
            <input id="confirm" name="confirm" required type="password" placeholder="Ulangi password"
              class="mt-1 block w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--sigap-red)]" />
          </div>

          <div>
            <label for="location" class="block text-sm font-medium text-[var(--sigap-dark)]">Kota (opsional)</label>
            <input id="location" name="location" type="text" placeholder="Jakarta"
              class="mt-1 block w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--sigap-red)]" />
          </div>

          <button type="submit" class="w-full mt-4 rounded-xl bg-[var(--sigap-red)] px-4 py-2 text-white text-sm font-medium shadow hover:bg-red-600 transition">Daftar</button>

          <p class="text-xs text-center text-[var(--sigap-gray)]">Dengan mendaftar, Anda menyetujui <a href="#" class="underline text-[var(--sigap-red)]">Syarat & Ketentuan</a></p>
        </form>

        <!-- Success message -->
        <div id="success" class="hidden mt-4 rounded-lg p-3 bg-green-50 border border-green-200 text-green-700 text-sm">
          Akun berhasil dibuat. (Demo, integrasikan dengan backend Anda.)
        </div>

        <!-- Footer -->
        <div class="mt-6 text-center text-sm text-[var(--sigap-gray)]">
          <p>Sudah punya akun? <a href="#" id="loginLink" class="font-medium text-[var(--sigap-red)]">Masuk</a></p>
        </div>
      </div>
    </section>

    <p class="mt-3 text-center text-xs text-gray-400">SIGAP.ID • By Achmad Kamal</p>
  </main>

  <!-- Halaman Login -->
  <div id="loginPage">
    <div class="login-container">
      <div class="login-left">
        <div class="logo">
          <h1>SIGAP<span>.id</span></h1>
        </div>
        <div class="welcome-text">
          <h2>Selamat Datang Kembali</h2>
          <p>Masuk ke akun Anda untuk mengakses dashboard SIGAP dan kelola aktivitas Anda.</p>
        </div>
      </div>
      
      <div class="login-right">
        <div class="login-header">
          <h2>Masuk ke Akun</h2>
          <p>Silakan masukkan email dan kata sandi Anda</p>
        </div>
        
        <form method="POST" action="">
          <div class="form-group">
            <label for="loginEmail">Email</label>
            <input type="email" id="loginEmail" name="email" class="form-control" placeholder="Masukkan alamat email" required autofocus>
          </div>
          
          <div class="form-group">
            <label for="loginPassword">Kata Sandi</label>
            <input type="password" id="loginPassword" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
          </div>
          
          <button type="submit" class="btn-login">Masuk</button>
        </form>
        
        <div class="login-footer">
          <p>Lupa kata sandi? <a href="#">Reset di sini</a></p>
          <p>Belum punya akun? <a href="#" id="registerLinkFromLogin">Daftar sekarang</a></p>
        </div>
      </div>
    </div>
  </div>

  <script>
    const form = document.getElementById('registerForm');
    const success = document.getElementById('success');
    const loginLink = document.getElementById('loginLink');
    const registerLinkFromLogin = document.getElementById('registerLinkFromLogin');
    const registerPage = document.getElementById('registerPage');
    const loginPage = document.getElementById('loginPage');
    
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      success.classList.remove('hidden');
      form.reset();
    });
    
    // Navigasi ke halaman login saat tombol "Masuk" diklik
    loginLink.addEventListener('click', (e) => {
      e.preventDefault();
      registerPage.style.display = 'none';
      loginPage.style.display = 'flex';
      document.title = "SIGAP.ID — Login";
    });
    
    // Navigasi kembali ke halaman register saat tombol "Daftar sekarang" diklik
    registerLinkFromLogin.addEventListener('click', (e) => {
      e.preventDefault();
      loginPage.style.display = 'none';
      registerPage.style.display = 'block';
      document.title = "SIGAP.ID — Register";
    });
  </script>
</body>
</html>