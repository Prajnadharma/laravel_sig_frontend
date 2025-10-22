<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Wisata Bali</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        h1 { text-align: center; background-color: #198754; color: white; padding: 10px 0; margin: 0; }
        #map { height: 80vh; width: 100%; }
        .login-box { padding: 10px; text-align: center; background: #f4f4f4; }
        .json-box { text-align: center; margin-top: 10px; }
        textarea { width: 80%; height: 200px; }
    </style>
</head>
<body>
    <h1>🗺️ Peta Wisata Bali</h1>

    {{-- 🔐 Box Login --}}
    <div class="login-box">
        <input type="email" id="email" placeholder="Email" />
        <input type="password" id="password" placeholder="Password" />
        <button onclick="login()">Login</button>
        <button onclick="logout()">Logout</button>
        <p id="loginStatus"></p>
    </div>

    {{-- 🗺️ Peta --}}
    <div id="map"></div>

    {{-- 📦 Data JSON dari API --}}
    <div class="json-box">
        <button onclick="fetchProtectedData()">Lihat Data JSON (API)</button>
        <br>
        <textarea id="apiData" readonly></textarea>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // ------------------------------
        // 🗺️ Inisialisasi Peta
        // ------------------------------
        const map = L.map('map').setView([-8.409518, 115.188919], 9);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '© OpenStreetMap'
        }).addTo(map);

        // Tambahkan marker dari backend (public data)
        const wisataData = @json($wisatas ?? []);
        wisataData.forEach(w => {
            const marker = L.marker([w.lat, w.lng]).addTo(map);
            marker.bindPopup(`
                <h3>${w.nama}</h3>
                <p><b>Kategori:</b> ${w.kategori}</p>
                <p><b>Alamat:</b> ${w.alamat}</p>
            `);
        });

        // ------------------------------
        // 🔐 Login ke API
        // ------------------------------
        async function login() {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!email || !password) {
                alert('Email dan password wajib diisi!');
                return;
            }

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('token', data.token);
                    document.getElementById('loginStatus').innerText = '✅ Login berhasil: ' + data.user.email;
                } else {
                    document.getElementById('loginStatus').innerText = '❌ ' + (data.message || 'Gagal login');
                }
            } catch (error) {
                console.error('Login error:', error);
                document.getElementById('loginStatus').innerText = '⚠️ Terjadi kesalahan koneksi';
            }
        }

        // ------------------------------
        // 🚪 Logout
        // ------------------------------
        function logout() {
            localStorage.removeItem('token');
            document.getElementById('loginStatus').innerText = '🚪 Logout berhasil';
            document.getElementById('apiData').value = '';
        }

        // ------------------------------
        // 📦 Ambil Data API dengan Token
        // ------------------------------
        async function fetchProtectedData() {
            const token = localStorage.getItem('token');
            if (!token) {
                alert('Silakan login dulu!');
                return;
            }

            try {
                const res = await fetch('/api/wisata', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (res.status === 401) {
                    document.getElementById('apiData').value = '❌ Unauthorized. Token mungkin sudah kadaluarsa.';
                } else {
                    document.getElementById('apiData').value = JSON.stringify(data, null, 2);
                }
            } catch (error) {
                console.error('Fetch error:', error);
                document.getElementById('apiData').value = '⚠️ Terjadi kesalahan saat mengambil data.';
            }
        }
    </script>
</body>
</html>
