<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
</head>
<body>
    <h1>403 - Akses Ditolak</h1>

    <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak untuk mengakses halaman ini.' }}</p>

    <p><a href="{{ route('ruang.index') }}">Kembali ke Daftar Ruang</a></p>
</body>
</html>
