<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Latihan Mandiri Laravel & Rest API Aplikasi Cuaca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #17be2d;
            font-family: Times New Roman, sans-serif;
        }

        .main-title {
            font-weight: 700;
            color: #334b70;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
            height: 100%;
        }

        .weather-card {
            background: linear-gradient(120deg, #376dc5, #6c91d4);
            color: white;
            border-radius: 12px;
            padding: 25px;
        }

        .form-control,
        .form-select {
            margin-bottom: 15px;
        }

        .btn-primary {
            background: #376dc5;
            border: none;
        }

        footer {
            color: #777;
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <h1 class="main-title mb-4">Latihan Mandiri</h1>

        <!-- BANNER CUACA -->
        <div class="weather-card mb-4">

            <h3>🌤️ Informasi Cuaca</h3>

            <h2 id="temperature">Memuat cuaca...</h2>

            <p id="weather-description">
                Mohon tunggu.
            </p>

            <p id="weather-detail"></p>

        </div>

        <div class="row g-4">

            <!-- FORM PESANAN -->
            <div class="col-lg-7">

                <div class="section-card">

                    <h3 class="mb-4">Form Pesanan</h3>

                    <form id="orderForm">

                        <label class="form-label">Nama Pelanggan</label>

                        <input type="text" class="form-control" name="customer_name" required>

                        <label class="form-label">Email</label>

                        <input type="email" class="form-control" name="email" required>

                        <label class="form-label">Alamat</label>

                        <textarea class="form-control" name="address" required></textarea>

                        <label class="form-label">Provinsi</label>

                        <select class="form-select" id="province" required>

                            <option value="">Memuat provinsi...</option>

                        </select>

                        <label class="form-label">Kabupaten/Kota</label>

                        <select class="form-select" id="city" required disabled>

                            <option value="">Pilih provinsi dahulu</option>

                        </select>

                        <label class="form-label">Jumlah Pesanan</label>

                        <input type="number" class="form-control" name="quantity" min="1" max="1000" required>

                        <label class="form-label">Catatan</label>

                        <textarea class="form-control" name="notes"></textarea>

                        <button type="submit" class="btn btn-primary w-100">

                            Kirim Pesanan

                        </button>

                    </form>

                    <div id="orderMessage" class="mt-3"></div>

                </div>

            </div>

            <!-- INFORMASI API -->
            <div class="col-lg-5">

                <div class="section-card">

                    <h3>REST API Produk</h3>

                    <p>API produk menyediakan lima endpoint CRUD.</p>

                    <ul>
                        <li>GET - Menampilkan produk.</li>
                        <li>POST - Menambahkan produk.</li>
                        <li>GET - Detail produk.</li>
                        <li>PUT - Memperbarui produk.</li>
                        <li>DELETE - Menghapus produk.</li>
                    </ul>

                    <hr>

                    <h5>Endpoint API</h5>

                    <code>GET /api/products</code>

                    <br><br>

                    <code>GET /api/products?search=laptop</code>

                    <hr>

                    <h5>Pengujian API</h5>

                    <p>
                        Gunakan Postman untuk menguji seluruh endpoint
                        dan validasi REST API.
                    </p>

                    <a href="https://www.postman.com/downloads/" target="_blank" class="btn btn-outline-primary">

                        Informasi Postman

                    </a>

                </div>

            </div>

        </div>

    </div>

    <footer>
        Latihan Mandiri Laravel | Form Pesanan, Cuaca, dan REST API
    </footer>

    <script>
        const provinceSelect = document.getElementById('province');
        const citySelect = document.getElementById('city');
        const orderForm = document.getElementById('orderForm');

        const orderMessage = document.getElementById('orderMessage');

        // Memuat provinsi
        async function loadProvinces() {

            try {

                const response = await fetch('/api/wilayah/provinces');

                if (!response.ok) {
                    throw new Error('Gagal memuat provinsi');
                }

                const result = await response.json();

                provinceSelect.innerHTML =
                    '<option value="">Pilih Provinsi</option>';

                result.data.forEach(province => {

                    const option = document.createElement('option');

                    option.value = province.code;
                    option.textContent = province.name;
                    option.dataset.name = province.name;

                    provinceSelect.appendChild(option);

                });

            } catch (error) {

                provinceSelect.innerHTML =
                    '<option value="">Data provinsi tidak tersedia</option>';

            }

        }

        // Memuat kota berdasarkan provinsi
        provinceSelect.addEventListener('change', async function () {

            const selected = provinceSelect.selectedOptions[0];

            citySelect.innerHTML =
                '<option value="">Memuat kota...</option>';

            citySelect.disabled = true;

            if (!this.value) {
                citySelect.innerHTML =
                    '<option value="">Pilih provinsi dahulu</option>';
                return;
            }

            try {

                const response = await fetch(
                    `/api/wilayah/regencies/${encodeURIComponent(this.value)}`
                );

                if (!response.ok) {
                    throw new Error('Gagal memuat kota');
                }

                const result = await response.json();

                citySelect.innerHTML =
                    '<option value="">Pilih Kabupaten/Kota</option>';

                result.data.forEach(city => {

                    const option = document.createElement('option');

                    option.value = city.code;
                    option.textContent = city.name;
                    option.dataset.name = city.name;

                    citySelect.appendChild(option);

                });

                citySelect.disabled = false;

            } catch (error) {

                citySelect.innerHTML =
                    '<option value="">Gagal memuat kabupaten/kota</option>';

            }

        });

        // Menampilkan cuaca
        async function loadWeather() {

            const temperature = document.getElementById('temperature');
            const description = document.getElementById('weather-description');
            const detail = document.getElementById('weather-detail');

            try {

                const response = await fetch('/api/weather');

                const result = await response.json();

                if (!result.success) {

                    temperature.textContent = 'Cuaca tidak tersedia';
                    description.textContent = result.message;

                    return;
                }

                const weatherCode = result.data.weather_code;

                let weatherText = 'Kondisi cuaca berubah-ubah';

                if (weatherCode === 0) {
                    weatherText = 'Cerah';
                } else if ([1, 2, 3].includes(weatherCode)) {
                    weatherText = 'Berawan';
                } else if ([45, 48].includes(weatherCode)) {
                    weatherText = 'Berkabut';
                } else if (weatherCode >= 51 && weatherCode <= 67) {
                    weatherText = 'Gerimis atau hujan';
                } else if (weatherCode >= 80 && weatherCode <= 82) {
                    weatherText = 'Hujan';
                } else if (weatherCode >= 95) {
                    weatherText = 'Badai petir';
                }

                temperature.textContent =
                    result.data.temperature + ' °C';

                description.textContent = weatherText;

                detail.textContent =
                    'Jakarta | Kelembapan: ' +
                    (result.data.humidity ?? '-') +
                    '% | Angin: ' +
                    (result.data.wind_speed ?? '-') +
                    ' km/jam';

            } catch (error) {

                temperature.textContent = 'Cuaca tidak tersedia';

                description.textContent =
                    'Informasi cuaca sementara tidak dapat dimuat.';

                detail.textContent =
                    'Silakan coba kembali nanti.';

            }

        }

        // Mengirim pesanan
        orderForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const province = provinceSelect.selectedOptions[0];
            const city = citySelect.selectedOptions[0];

            if (!province.value || !city.value) {

                orderMessage.className = 'alert alert-danger mt-3';
                orderMessage.textContent =
                    'Silakan pilih provinsi dan kota terlebih dahulu.';

                return;
            }

            const formData = new FormData(orderForm);

            const data = Object.fromEntries(formData.entries());

            data.province_code = province.value;
            data.province_name = province.dataset.name || province.textContent;

            data.city_code = city.value;
            data.city_name = city.dataset.name || city.textContent;

            data.quantity = Number(data.quantity);

            try {

                const response = await fetch('/api/orders', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify(data)

                });

                const result = await response.json();

                if (!response.ok) {

                    const errors = result.errors
                        ? Object.values(result.errors).flat().join(', ')
                        : result.message;

                    throw new Error(errors || 'Pesanan gagal disimpan.');

                }

                orderMessage.className = 'alert alert-success mt-3';

                orderMessage.textContent =
                    result.message + ' Nomor pesanan: ' + result.data.id;

                orderForm.reset();

                citySelect.disabled = true;

                citySelect.innerHTML =
                    '<option value="">Pilih provinsi dahulu</option>';

            } catch (error) {

                orderMessage.className = 'alert alert-danger mt-3';

                orderMessage.textContent = error.message;

            }

        });

        // Jalankan ketika halaman dibuka
        loadProvinces();
        loadWeather();

    </script>

</body>

</html>