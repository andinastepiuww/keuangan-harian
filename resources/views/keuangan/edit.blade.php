<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi</title>
</head>
<style>
body {
    font-family: 'Nunito', Arial, sans-serif;
    background: linear-gradient(135deg, #fce4ec 0%, #fdf2f8 50%, #f8e1f4 100%);
    margin: 0;
    padding: 40px 20px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* ── Heading ── */
h2 {
    font-size: 24px;
    font-weight: 800;
    color: #b5196e;
    margin-top: 0;
    margin-bottom: 24px;
    letter-spacing: -0.5px;
}

h2::before {
    content: '✏️ ';
}

/* ── Back Link ── */
.back-link {
    display: inline-block;
    margin-top: 20px; /* ✅ jarak dari card */
    color: #be185d;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
}


.back-link:hover {
    color: #ec4899;
    text-decoration: underline;
}

/* ── Wrap the whole form in a card ── */
form {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(10px);
    padding: 32px;
    border-radius: 24px;
    box-shadow: 0 8px 32px rgba(236, 72, 153, 0.13), 0 1px 0 rgba(255,255,255,0.9) inset;
    border: 1.5px solid rgba(249, 168, 212, 0.4);
    width: 100%;
    max-width: 480px;
    box-sizing: border-box;
}

/* Card wrapper for h2 + form together */
body > h2,
body > form {
    max-width: 480px;
    width: 100%;
}

body {
    flex-direction: column;
    align-items: center;
}

/* ── Labels ── */
label {
    display: block;
    font-weight: 700;
    color: #9d174d;
    font-size: 14px;
    margin-bottom: 6px;
    letter-spacing: 0.2px;
}

/* ── Inputs & Select ── */
input[type="text"],
input[type="number"],
input[type="date"],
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
    margin-bottom: 20px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    appearance: none;
    -webkit-appearance: none;
    display: block;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="date"]:focus,
select:focus {
    border-color: #ec4899;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    background: #fff;
}

/* Custom select arrow */
select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ec4899' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-color: #fff0f6;
    padding-right: 40px;
    cursor: pointer;
}

/* Hide the <br> visual gaps since we use margin instead */
br { display: none; }

/* ── Submit Button ── */
button[type="submit"] {
    width: 100%;
    padding: 13px;
    margin-top: 4px;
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

button[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(236, 72, 153, 0.45);
}

button[type="submit"]:active {
    transform: translateY(0);
}
</style>
<body>
<h2>Edit Transaksi</h2>

<form action="/transaksi/{{ $transaksi->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Keterangan</label><br>
    <input type="text" name="keterangan" value="{{ $transaksi->keterangan }}"><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" value="{{ $transaksi->jumlah }}"><br><br>

    <label>Jenis</label><br>
    <select name="jenis">
        <option value="masuk" {{ $transaksi->jenis == 'masuk' ? 'selected' : '' }}>Masuk</option>
        <option value="keluar" {{ $transaksi->jenis == 'keluar' ? 'selected' : '' }}>Keluar</option>
    </select><br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}"><br><br>

    <button type="submit">Update</button>
</form>
<a href="/transaksi" class="back-link">← Kembali ke Daftar Transaksi</a>

</body>
</html>