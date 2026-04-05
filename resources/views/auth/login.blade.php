<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Saranify</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root { --navy: #1e3a8a; --blue: #3b82f6; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0; background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            background-attachment: fixed; min-height: 100vh;
            display: flex; justify-content: center; align-items: center; padding: 20px;
        }

        .login-card {
            width: 100%; max-width: 400px;
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px);
            border-radius: 28px; padding: 35px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .brand-text { font-weight: 800; font-size: 22px; color: var(--navy); display: block; text-align: center; letter-spacing: -1px; }
        .sub-text { color: #64748b; font-size: 11px; font-weight: 700; text-align: center; margin-bottom: 25px; text-transform: uppercase; }

        /* Tab Switcher */
        .tab-box { display: grid; grid-template-columns: 1fr 1fr; background: rgba(0, 0, 0, 0.05); padding: 5px; border-radius: 12px; margin-bottom: 25px; }
        .tab-btn { text-align: center; padding: 8px; font-size: 11px; font-weight: 800; color: #64748b; cursor: pointer; border-radius: 10px; transition: 0.2s; }
        .tab-btn.active { background: #fff; color: var(--navy); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        .input-label { font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 6px; display: block; margin-left: 2px; }
        .input-container { position: relative; margin-bottom: 15px; }
        
        .form-input {
            background: #f8fafc; border: none; border-radius: 12px;
            padding: 10px 16px; width: 100%; font-weight: 600; font-size: 13.5px;
            color: #1e293b; transition: 0.2s;
        }
        .form-input:focus { outline: none; background: #fff; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .readonly-bg { background: #f1f5f9; cursor: not-allowed; color: #64748b; font-size: 12px; }

        .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; font-size: 16px; }

        .btn-masuk {
            background: #2563eb; color: white !important; border: none; width: 100%;
            padding: 13px; border-radius: 14px; font-weight: 800; font-size: 13px;
            margin-top: 10px; transition: 0.3s; box-shadow: 0 8px 15px rgba(37, 99, 235, 0.2);
        }
        .btn-masuk:hover { background: #1d4ed8; transform: translateY(-2px); }
        .back-home { display: block; text-align: center; margin-top: 25px; font-size: 11px; font-weight: 700; color: #94a3b8; text-decoration: none; }
        
        /* Custom Alert yang lebih rapi */
        .custom-alert {
            background-color: #fee2e2; border: 1px solid #fecaca; color: #b91c1c;
            padding: 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center">
            <span class="brand-text">SARANIFY</span>
            <p class="sub-text">Aspirasi Digital Siswa</p>
        </div>

        @if(session('error'))
            <div class="custom-alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="custom-alert">
                <i class="bi bi-x-circle-fill fs-5"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tab-box">
            <div id="btn-siswa" class="tab-btn active" onclick="setMode('siswa')">SISWA</div>
            <div id="btn-admin" class="tab-btn" onclick="setMode('admin')">ADMIN</div>
        </div>

        <form action="{{ route('login') }}" method="POST" id="loginForm">
            @csrf
            <input type="hidden" name="role" id="role-input" value="siswa">

            <div id="siswa-only-fields">
                <label class="input-label">NISN</label>
                <div class="input-container">
                    <input type="text" name="nisn" id="input-nisn" class="form-input" placeholder="Masukkan NISN" required>
                </div>

                <label class="input-label">Nama Lengkap</label>
                <div class="input-container">
                    <input type="text" id="auto-nama" class="form-input readonly-bg" readonly placeholder="">
                </div>

                <label class="input-label">Kelas / Jurusan</label>
                <div class="input-container">
                    <input type="text" id="auto-kelas" class="form-input readonly-bg" readonly placeholder="">
                </div>
            </div>

            <div id="admin-only-fields" style="display: none;">
                <label class="input-label">Username</label>
                <div class="input-container">
                    <input type="text" name="username" id="input-username" class="form-input" placeholder="Masukkan Username" disabled>
                </div>
            </div>

            <label class="input-label">Password</label>
            <div class="input-container">
                <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
                <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
            </div>

            <button type="submit" class="btn-masuk text-uppercase">Masuk</button>
        </form>

        <a href="/" class="back-home">
            <i class="bi bi-arrow-left-short"></i> Kembali ke Beranda
        </a>
    </div>

    <script>
        function setMode(role) {
            const btnSiswa = document.getElementById('btn-siswa');
            const btnAdmin = document.getElementById('btn-admin');
            
            const siswaFields = document.getElementById('siswa-only-fields');
            const adminFields = document.getElementById('admin-only-fields');
            
            const inputNisn = document.getElementById('input-nisn');
            const inputUser = document.getElementById('input-username');

            document.getElementById('role-input').value = role;

            if (role === 'siswa') {
                btnSiswa.classList.add('active');
                btnAdmin.classList.remove('active');
                
                siswaFields.style.display = 'block';
                adminFields.style.display = 'none';
                
                // SISWA MODE: Enable NISN, Disable Username
                inputNisn.disabled = false;
                inputNisn.setAttribute('required', 'required');
                
                inputUser.disabled = true; 
                inputUser.removeAttribute('required');
                inputUser.value = ""; 
                
            } else {
                btnAdmin.classList.add('active');
                btnSiswa.classList.remove('active');
                
                adminFields.style.display = 'block';
                siswaFields.style.display = 'none';
                
                // ADMIN MODE: Enable Username, Disable NISN
                inputUser.disabled = false;
                inputUser.setAttribute('required', 'required');
                
                inputNisn.disabled = true; 
                inputNisn.removeAttribute('required');
                inputNisn.value = ""; 
                
                document.getElementById('auto-nama').value = "";
                document.getElementById('auto-kelas').value = "";
            }
        }

        // Toggle Password
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');
        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('bi-eye-fill');
            this.classList.toggle('bi-eye-slash-fill');
        });

        // Autofill logic
        document.getElementById('input-nisn').addEventListener('input', function() {
            let val = this.value;
            if (val.length >= 3) {
                fetch(`/api/get-siswa/${val}`)
                    .then(response => {
                        if (!response.ok) throw new Error("Gagal fetch");
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            document.getElementById('auto-nama').value = data.data.nama_lengkap;
                            document.getElementById('auto-kelas').value = data.data.kelas;
                        } else {
                            // Kosongkan jika tidak ketemu
                        }
                    })
                    .catch(error => console.log('Siswa tidak ditemukan'));
            }
        });
    </script>
</body>
</html>