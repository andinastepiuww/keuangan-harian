<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
body {
    font-family: 'Nunito', Arial, sans-serif;
    background: linear-gradient(135deg, #fce4ec 0%, #fdf2f8 50%, #f8e1f4 100%);
    margin: 0;
    padding: 20px;
    min-height: 100vh;
}

.container {
    max-width: 520px;
    margin: 0 auto;
}

/* ── Back Link ── */
.back-link {
    display: inline-block;
    margin-bottom: 18px;
    color: #be185d;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    transition: color 0.15s ease, gap 0.15s ease;
}

.back-link:hover {
    color: #ec4899;
    text-decoration: underline;
}

/* ── Card ── */
.card {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(10px);
    padding: 32px;
    border-radius: 24px;
    box-shadow: 0 8px 32px rgba(236, 72, 153, 0.13), 0 1px 0 rgba(255,255,255,0.9) inset;
    border: 1.5px solid rgba(249, 168, 212, 0.4);
}

/* ── Heading ── */
h1 {
    margin-top: 0;
    font-size: 24px;
    font-weight: 800;
    color: #b5196e;
    letter-spacing: -0.5px;
    margin-bottom: 20px;
}

h1::before {
    content: '🌸 ';
}

/* ── Labels ── */
label {
    display: block;
    margin: 16px 0 8px;
    font-weight: 700;
    color: #9d174d;
    font-size: 14px;
    letter-spacing: 0.2px;
}

/* ── Inputs & Select ── */
input[type="text"],
input[type="date"],
input[type="number"],
select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #f9a8d4;
    border-radius: 50px;
    box-sizing: border-box;
    background: #fff0f6;
    color: #4a1535;
    font-family: 'Nunito', Arial, sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    appearance: none;
    -webkit-appearance: none;
}

input[type="text"]:focus,
input[type="date"]:focus,
input[type="number"]:focus,
select:focus {
    border-color: #ec4899;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    background: #fff;
}

input::placeholder {
    color: #d8a0bb;
}

/* Select arrow */
select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ec4899' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 40px;
    cursor: pointer;
}

/* ── Submit Button ── */
button {
    width: 100%;
    padding: 13px;
    margin-top: 24px;
    border: none;
    border-radius: 50px;
    background: linear-gradient(135deg, #f472b6, #ec4899);
    color: #fff;
    font-family: 'Nunito', Arial, sans-serif;
    font-weight: 800;
    font-size: 15px;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(236, 72, 153, 0.38);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    letter-spacing: 0.3px;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(236, 72, 153, 0.45);
}

button:active {
    transform: translateY(0);
}

/* ── Alerts ── */
.alert {
    padding: 14px 16px;
    border-radius: 14px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600;
}

.alert-danger {
    background: linear-gradient(90deg, #ffe4e6, #fdf2f8);
    color: #9d174d;
    border: 1.5px solid #fda4af;
}

.alert-danger::before {
    content: '💔 ';
}

.alert-success {
    background: linear-gradient(90deg, #fce7f3, #fdf4ff);
    color: #9d174d;
    border: 1.5px solid #f9a8d4;
}

.alert-success::before {
    content: '✨ ';
}

/* ── Field Errors ── */
.field-error {
    margin-top: 6px;
    color: #e11d48;
    font-size: 13px;
    font-weight: 600;
    padding-left: 4px;
}

.field-error::before {
    content: '⚠ ';
    font-size: 11px;
}
    </style>
</head>
<body>
    <div class="container">
        <a href="/transaksi" class="back-link">← Kembali ke Daftar Transaksi</a>
        <div class="card">
            <h1>Tambah Transaksi</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/transaksi" method="POST">
                @csrf

                <label for="tanggal">Tanggal</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal') }}" required>

                <label for="keterangan">Keterangan</label>
                <input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Bayar listrik" required>

                <label for="jumlah">Jumlah</label>
                <input id="jumlah" type="number" name="jumlah" value="{{ old('jumlah') }}" min="0" required>

                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis" required>
                    <option value="masuk" {{ old('jenis') === 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="keluar" {{ old('jenis') === 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                </select>

                <button type="submit">Simpan Transaksi</button>
            </form>
        </div>
    </div>
</body>
</html>