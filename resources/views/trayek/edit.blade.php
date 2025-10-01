<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trayek: {{ $trayek['nama'] }}</title>
</head>
<body>
    <h1>Edit Trayek: {{ $trayek['nama'] }}</h1>

    <form action="{{ route('trayek.update', ['id_trayek' => $trayek['id']]) }}" method="post">
        @csrf
        <label for="nama">Nama Trayek:</label><br>
        <input type="text" id="nama" name="nama" value="{{ $trayek['nama'] }}" style="width: 300px;"><br><br>

        <label for="jalur_lewat">Jalur yang Dilewati:</label><br>
        <textarea id="jalur_lewat" name="jalur_lewat" rows="4" cols="50">{{ $trayek['jalur_lewat'] }}</textarea><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
    <br>
    <a href="{{ route('trayek.index') }}">Batal</a>
</body>
</html>