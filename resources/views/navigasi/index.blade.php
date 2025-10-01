<!DOCTYPE html>
<html>
<head>
    <title>Pencarian Rute Navigasi</title>
</head>
<body>
    <h2>Cari Rute Perjalanan Anda</h2>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('navigasi.cari') }}" method="post">
        @csrf
        <label>Titik Awal:</label><br>
        <input type="text" name="titik_awal" placeholder="Contoh: Stasiun Bandung"><br><br>

        <label>Tujuan:</label><br>
        <input type="text" name="tujuan" placeholder="Contoh: Gedung Sate"><br><br>

        <button type="submit">Cari Rute</button>
    </form>
</body>
</html>