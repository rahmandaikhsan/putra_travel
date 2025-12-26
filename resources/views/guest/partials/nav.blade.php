<nav class="main-navigation" id="mainNav">
    <div class="nav-container">
      <!-- Logo -->
      <a href="{{ route('guest.beranda') }}" class="brand-logo">
        <img src="assets/images/logo/logo.png" alt="Logo" class="logo-img" />
      </a>
  
      <!-- Menu Utama -->
      <ul class="nav-menu" id="navMenu">
        <li class="nav-item"><a href="{{ route('guest.beranda') }}" class="nav-link">Beranda</a></li>
        <li class="nav-item"><a href="#about" class="nav-link">Tentang Kami</a></li>
        <li class="nav-item"><a href="#pricing" class="nav-link">Cek Tiket</a></li>
        <li class="nav-item"><a href="#contact" class="nav-link">Kontak Kami</a></li>
  
        <!-- Auth Buttons (belum login) -->
        <div class="auth-buttons" id="authButtons">
          <a href="#" class="btn-login" id="btnShowLogin">
            <i class="fa fa-user" style="margin-right: 2px; color:#2563EB;"></i> Login
          </a>
          <a href="#" class="btn-register" id="btnShowRegister">Daftar</a>
        </div>
  
        <!-- User Dropdown (sudah login) -->
        <div class="user-dropdown" id="userDropdown">
          <div class="user-button">
            <div style="display: flex; align-items: center; gap: 12px;">
              <div class="user-avatar" id="userAvatar">J</div>
              <div class="user-info">
                <div class="user-name" id="userName">
                    {{ Auth::check() ? Auth::user()->nama : 'Guest' }}
                  </div>
                  <div class="user-email" id="userEmail">
                    {{ Auth::check() ? Auth::user()->email : 'guest@example.com' }}
                  </div>
              </div>
            </div>
            <i class="fas fa-chevron-down dropdown-arrow"></i>
          </div>
  
          <div class="dropdown-menu">  
            <div class="dropdown-items">
              <a href="#profile" class="dropdown-item">
                <i class="fa-regular fa-user"></i> <span>Profil Saya</span>
              </a>
            <a href="{{ route('my.ticket') }}" class="dropdown-item">
    <i class="fa-regular fa-ticket"></i> <span>E-Tiket Saya</span>
</a>

              <a href="#settings" class="dropdown-item">
                <i class="fa-regular fa-gear"></i> <span>Pengaturan</span>
              </a>
              <div class="dropdown-divider"></div>
              <a href="#logout" class="dropdown-item logout" id="btnLogout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Keluar</span>
              </a>
            </div>
          </div>
        </div>
      </ul>
  
      <!-- Tombol Mobile -->
      <div class="mobile-toggle" id="mobileToggle">
        <span class="toggle-line"></span>
        <span class="toggle-line"></span>
        <span class="toggle-line"></span>
      </div>
    </div>
  </nav>
  

  <div class="modal-overlay" id="modalLogin">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Masuk</h2>
        <p>Masuk untuk melanjutkan pemesanan</p>
        <button class="modal-close" onclick="closeModal('modalLogin')">
          <i class="fas fa-times"></i>
        </button>
      </div>
  
      <form id="formLogin">
        @csrf
        <div class="modal-body">
          <div id="loginError" style="display:none;" class="alert alert-error"></div>
      
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-input" placeholder="Masukkan email" required>
          </div>
      
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
          </div>
      
          <button type="submit" class="btn-submit">Masuk</button>
        </div>
      </form>
      
  
      <div class="modal-footer">
        Belum punya akun? <a onclick="switchModal('modalLogin', 'modalRegister')">Daftar sekarang</a>
      </div>
    </div>
  </div>
  
  <div class="modal-overlay" id="modalRegister">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Daftar</h2>
        <p>Buat akun untuk mulai memesan</p>
        <button class="modal-close" onclick="closeModal('modalRegister')">
          <i class="fas fa-times"></i>
        </button>
      </div>
  
      <form id="formRegister">
        @csrf
        <div class="modal-body">
          <div id="registerError" style="display:none;" class="alert alert-error"></div>
  
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
          </div>
  
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-input" placeholder="Masukkan email" required>
          </div>
  
          <div class="form-group">
            <label>No. Telepon</label>
            <input type="tel" name="no_telp" class="form-input" placeholder="Masukkan no. telepon" required>
          </div>

  
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
          </div>
  
          <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-input" placeholder="Masukkan ulang password" required>
          </div>
  
          <button type="submit" class="btn-submit">Daftar</button>
        </div>
      </form>
  
      <div class="modal-footer">
        Sudah punya akun? <a onclick="switchModal('modalRegister', 'modalLogin')">Masuk</a>
      </div>
    </div>
  </div>
  

  <div id="successPopup" class="success-popup" style="display:none;">
    <i class="fa fa-check-circle"></i>
    <h3 id="successTitle">Berhasil</h3>
    <p id="successMessage">Operasi berhasil dilakukan.</p>
  </div>


  <script>
  
  const mobileToggle = document.getElementById('mobileToggle');
  const navMenu = document.getElementById('navMenu');
  mobileToggle.addEventListener('click', () => {
    mobileToggle.classList.toggle('active');
    navMenu.classList.toggle('active');
  });
  

  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      mobileToggle.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });
  
  
  const mainNav = document.getElementById('mainNav');
  window.addEventListener('scroll', () => {
    mainNav.classList.toggle('scrolled', window.scrollY > 50);
  });
  
 
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', e => {
      const targetId = link.getAttribute('href');
      if (targetId.startsWith('#')) {
        e.preventDefault();
        const target = document.querySelector(targetId);
        if (target) {
          window.scrollTo({ top: target.offsetTop - 70, behavior: 'smooth' });
        }
      }
    });
  });
  

  function openModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  
  function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = 'auto';
  }
  
  function switchModal(from, to) {
    closeModal(from);
    setTimeout(() => openModal(to), 300);
  }
  

  document.getElementById('btnShowLogin').addEventListener('click', e => {
    e.preventDefault();
    openModal('modalLogin');
  });
  
  document.getElementById('btnShowRegister').addEventListener('click', e => {
    e.preventDefault();
    openModal('modalRegister');
  });
  
  /* ---------- Overlay Click ---------- */
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) closeModal(overlay.id);
    });
  });
  
 
  document.getElementById('formLogin').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    try {
        const response = await fetch('/login', {
  method: 'POST',
  body: formData,
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
  },
  credentials: 'same-origin' // 🔥 wajib supaya cookie session dikirim & diterima
});
      const data = await response.json();
      if (response.ok) {
        updateUserUI(data.user);
        closeModal('modalLogin');
        window.location.reload();
      } else {
        showError('loginError', data.message || 'Login gagal');
      }
    } catch {
      showError('loginError', 'Terjadi kesalahan. Silakan coba lagi.');
    }
  });
  
  
  document.getElementById('formRegister').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    try {
        const response = await fetch('/register', {

        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      });
      const data = await response.json();
      if (response.ok) {
        updateUserUI(data.user);
        closeModal('modalRegister');
        window.location.reload();
      } else {
        const errors = data.errors || {};
        const msg = Object.values(errors).flat().join(', ') || data.message || 'Registrasi gagal';
        showError('registerError', msg);
      }
    } catch {
      showError('registerError', 'Terjadi kesalahan. Silakan coba lagi.');
    }
  });
  

  document.getElementById('btnLogout').addEventListener('click', async e => {
  e.preventDefault();
  try {
    const response = await fetch('{{ route("logout") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    if (response.ok) {
      // ✅ Arahkan ke beranda, bukan reload halaman sekarang
      window.location.href = '/';
    }
  } catch (err) {
    console.error('Logout error:', err);
  }
});

  
  function updateUserUI(user) {
    document.getElementById('authButtons').style.display = 'none';
    document.getElementById('userDropdown').classList.add('active');
    document.getElementById('userName').textContent = user.nama;
    document.getElementById('userAvatar').textContent = user.nama.charAt(0).toUpperCase();
  }
  
  function showError(id, msg) {
    const el = document.getElementById(id);
    el.textContent = msg;
    el.style.display = 'block';
    setTimeout(() => (el.style.display = 'none'), 5000);
  }
  
  window.addEventListener('DOMContentLoaded', () => {
    @auth
      updateUserUI({
        nama: '{{ auth()->user()->nama }}',
        email: '{{ auth()->user()->email }}'
      });
    @endauth
  });

</script>
  