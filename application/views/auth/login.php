<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico') ?>">
<title>Login - Monitoring Penggunaan BBM</title>

<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
  font-family: 'Segoe UI', Tahoma, sans-serif;
  height: 100vh;

  /* ===== BACKGROUND (BISA DIATUR SIZE) ===== */
  background-image: url('<?=  base_url('assets/img/warehouse2.png'); ?>');
  background-size: cover;   /* ganti: cover / contain / auto */
  background-repeat: no-repeat;
  background-position: center;

  /* Overlay ungu agar form lebih menonjol */
  background-color: rgba(50, 0, 80, 0.45);
  background-blend-mode: overlay;

  display: flex;
  justify-content: center;
  align-items: center;

  padding: 20px; /* biar responsif saat layar kecil */
}


  /* Lapisan blur agar elegan */
  body::before {
    content: "";
    position: absolute;
    inset: 0;
    backdrop-filter: blur(4px);
    background: rgba(255,255,255,0.25);
  }

  /* Wrapper agar tetap muncul di atas background */
  .login-wrapper {
    width: 90%;
    max-width: 780px;
    height: 460px;
    background: #fff;
    border-radius: 16px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.25);
    animation: fadeInUp 0.6s ease forwards;
    position: relative;
    z-index: 2; /* penting */
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ==== PANEL KIRI ==== */
  .left-panel {
    width: 55%;
    background: #ffffffc4;
    backdrop-filter: blur(6px);
    padding: 2.5rem 3rem;
  }

  h1 {
    color: #6b1eb4;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 1.8rem;
  }

  label {
    font-size: 0.9rem;
    color: #4a3a83;
    margin-bottom: 0.4rem;
    display: block;
    font-weight: 600;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    border: none;
    border-bottom: 2px solid #c5b3f3;
    padding: 0.8rem 0.3rem;
    background: transparent;
    font-size: 1rem;
    transition: border-color 0.3s;
  }

  input:focus { border-color: #6b1eb4; outline: none; }

  .password-wrapper { position: relative; }

  .toggle-password {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: none;
    color: #6b1eb4;
    cursor: pointer;
    font-weight: bold;
  }

  button[type="submit"] {
    width: 100%;
    margin-top: 2rem;
    background: linear-gradient(90deg, #6b1eb4, #b09dee);
    color: #fff;
    border: none;
    padding: 1rem;
    border-radius: 30px;
    cursor: pointer;
    font-size: 1.1rem;
    box-shadow: 0 6px 20px rgba(107,30,180,0.3);
  }

  .error-message {
    margin-top: 1rem;
    color: #d32f2f;
    font-weight: 600;
    display: none;
  }

  /* ==== PANEL KANAN ==== */
  .right-panel {
    width: 45%;
    background: linear-gradient(135deg, #6b1eb4cc, #4a0d78cc);
    backdrop-filter: blur(6px);
    color: white;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
  }

  .right-panel img {
    width: 150px;
    margin-bottom: 1.5rem;
  }

  .right-panel h2 {
    font-weight: 600;
    margin-bottom: 0.8rem;
    letter-spacing: 0.5px;
  }

  .right-panel p {
    max-width: 260px;
    opacity: 0.9;
    line-height: 1.4;
  }

  .change-to-win {
  font-family: 'Poppins', sans-serif;
  text-align: center;
  margin-top: 40px;
  font-weight: 800;
  font-size: 1.5rem;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 1px;

  /* Warna api ungu */
  background: linear-gradient(90deg, #8300ff, #d500ff);
  padding: 10px 18px;
  border-radius: 30px;

  /* Glow energi kuat */
  box-shadow: 0 0 12px rgba(180, 0, 255, 0.8),
              0 0 25px rgba(120, 0, 200, 0.5);

  /* Animasi ledakan semangat */
  animation: energyPulse 1.5s ease-in-out infinite;
}

@keyframes energyPulse {
  0% { transform: scale(1); box-shadow: 0 0 12px rgba(180,0,255,0.8); }
  50% { transform: scale(1.05); box-shadow: 0 0 35px rgba(180,0,255,1); }
  100% { transform: scale(1); box-shadow: 0 0 12px rgba(180,0,255,0.8); }
}




  /* RESPONSIVE */
  @media(max-width: 720px) {
    body { padding: 20px; }
    .login-wrapper { flex-direction: column; height: auto; }
    .left-panel, .right-panel { width: 100%; padding: 2rem; }
    .right-panel { padding-bottom: 3rem; }
  }

</style>
</head>
<body>

<div class="login-wrapper">

  <!-- KIRI (FORM) -->
  <div class="left-panel">
    <h1>Login - Monitoring BBM</h1>

    <form action="<?= site_url('auth/login') ?>" method="post" id="loginForm" novalidate>
      <label>Username</label>
      <input type="text" id="username" name="username" required>

      <label style="margin-top:1.2rem;">Password</label>
      <div class="password-wrapper">
        <input type="password" id="password" name="password" required>
        <button type="button" class="toggle-password">Show</button>
      </div>

      <button type="submit">Login</button>

<div class="change-to-win">Change To Win</div>

<div id="errorMsg" class="error-message"></div>

    </form>
  </div>

  <!-- KANAN (UNGU + LOGO) -->
  <div class="right-panel">
    <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo IJS">
    <h2>PT. Irian Jaya Sehat</h2>
    <p>Selamat datang di sistem login anggota. Silakan masuk untuk melanjutkan.</p>
  </div>

</div>

<script>
const togglePasswordBtn = document.querySelector('.toggle-password');
const passwordInput = document.getElementById('password');

togglePasswordBtn.addEventListener('click', () => {
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    togglePasswordBtn.textContent = 'Hide';
  } else {
    passwordInput.type = 'password';
    togglePasswordBtn.textContent = 'Show';
  }
});
</script>

</body>
</html>
