<!DOCTYPE html>
<html>
<head>
    <title>Nilai Siswa</title>
</head>
<body>
    <h2>Data Nilai Siswa</h2>
    <p>Nama: {{ $nama }}</p>
    <p>Mata Pelajaran: {{ $mapel }}</p>
    <p>Nilai: {{ $nilai }}</p>
    <p>Status: 
        @if ($nilai >= 75)
            Lulus
        @else
            Tidak Lulus
        @endif
    </p>
</body>
</html>
