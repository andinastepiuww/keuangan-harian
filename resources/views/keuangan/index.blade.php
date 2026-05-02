<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Keuangan Harian</title>
    <style>
body {
    font-family: 'Nunito', Arial, sans-serif;
    background: linear-gradient(135deg, #fce4ec 0%, #fdf2f8 50%, #f8e1f4 100%);
    margin: 0;
    padding: 20px;
    min-height: 100vh;
}

.container {
    max-width: 900px;
    margin: 0 auto;
}

/* ── Header ── */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}

.header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 800;
    color: #b5196e;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 8px rgba(236, 72, 153, 0.15);
}

/* ── Button ── */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(135deg, #f472b6, #ec4899);
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(236, 72, 153, 0.35);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(236, 72, 153, 0.45);
}

.btn:active {
    transform: translateY(0);
}

/* ── Cards ── */
.card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(236, 72, 153, 0.12), 0 1px 0 rgba(255,255,255,0.9) inset;
    border: 1.5px solid rgba(249, 168, 212, 0.4);
    padding: 24px;
    margin-bottom: 20px;
}

/* ── Saldo ── */
.saldo {
    font-size: 22px;
    font-weight: 800;
    color: #be185d;
    display: flex;
    align-items: center;
    gap: 8px;
}

.saldo::before {
    content: '🌸';
    font-size: 20px;
}

/* ── Filter Form Inputs ── */
form input[type="date"],
form input[type="number"],
form select {
    padding: 9px 14px;
    border: 1.5px solid #f9a8d4;
    border-radius: 50px;
    background: #fff0f6;
    color: #831843;
    font-family: 'Nunito', Arial, sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

form input[type="date"]:focus,
form input[type="number"]:focus,
form select:focus {
    border-color: #ec4899;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
}

/* Override inline btn colors for filter buttons */
.btn[style*="background: #16a34a"],
.btn[style*="background:#16a34a"] {
    background: linear-gradient(135deg, #f9a8d4, #ec4899) !important;
}

.btn[style*="background: #64748b"],
.btn[style*="background:#64748b"] {
    background: linear-gradient(135deg, #e9b8d0, #c084a0) !important;
}

.btn[style*="background: #dc2626"],
.btn[style*="background:#dc2626"] {
    background: linear-gradient(135deg, #fda4af, #f43f5e) !important;
    box-shadow: 0 4px 14px rgba(244, 63, 94, 0.3);
}

/* ── Table ── */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}

.table thead tr {
    background: linear-gradient(90deg, #fce7f3, #fdf2f8);
    border-radius: 12px;
}

.table th {
    padding: 14px 12px;
    border-bottom: 2px solid #fbcfe8;
    color: #9d174d;
    font-weight: 800;
    font-size: 13px;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.table td {
    padding: 14px 12px;
    border-bottom: 1px solid #fce7f3;
    color: #4a1535;
    font-size: 14px;
    vertical-align: middle;
}

.table tbody tr {
    transition: background 0.15s ease;
}

.table tbody tr:hover {
    background: #fff0f8;
}

.table tbody tr:last-child td {
    border-bottom: none;
}

/* ── Status Colors ── */
.status {
    font-weight: 700;
}

.masuk {
    color: #0d9488;
}

.keluar {
    color: #e11d48;
}

/* ── Flash message ── */
.flash {
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 20px;
    font-weight: 600;
}

.flash-success {
    background: linear-gradient(90deg, #fce7f3, #fdf4ff);
    color: #9d174d;
    border: 1.5px solid #f9a8d4;
}

.flash-success::before {
    content: '✨ ';
}

/* ── Empty State ── */
.empty-state {
    color: #c084a0;
    padding: 32px 18px;
    text-align: center;
    font-size: 15px;
}

.empty-state::before {
    content: '🌷\A';
    white-space: pre;
    font-size: 28px;
    display: block;
    margin-bottom: 8px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Catatan Keuangan</h1>
            <a href="/transaksi/create" class="btn">Tambah Transaksi</a>
        </div>

        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="saldo">Saldo saat ini: Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>

        <form method="GET" action="/transaksi" style="margin-bottom:20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" style="padding:8px; border:1px solid #d1d5db; border-radius:8px;">
            <input type="number" name="jumlah" placeholder="Jumlah" value="{{ request('jumlah') }}" style="padding:8px; border:1px solid #d1d5db; border-radius:8px; min-width:120px;">
            <select name="jenis" style="padding:8px; border:1px solid #d1d5db; border-radius:8px;">
                <option value="">Semua</option>
                <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
            <button type="submit" class="btn" style="background: #16a34a;">Cari</button>
            <a href="/transaksi" class="btn" style="background: #64748b;">Reset</a>
        </form>

        <div class="card">
            @if ($transaksis->isEmpty())
                <div class="empty-state">Belum ada transaksi. Silakan tambah transaksi baru.</div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th class="status">Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $transaksi)
                            <tr>
                                <td>{{ $transaksi->tanggal }}</td>
                                <td>{{ $transaksi->keterangan }}</td>
                                <td>{{ ucfirst($transaksi->jenis) }}</td>
                                <td class="status {{ $transaksi->jenis === 'masuk' ? 'masuk' : 'keluar' }}">
                                    {{ $transaksi->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                </td>
                                <td>
                                    <a href="/transaksi/{{ $transaksi->id }}/edit" class="btn">Edit</a>
                                    <form action="/transaksi/{{ $transaksi->id }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="background: #dc2626;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>