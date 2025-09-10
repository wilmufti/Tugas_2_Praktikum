<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
</head>

<body>
    <h1>mahasiswa</h1>
    <ul>
        @foreach ($mahasiswa as $mhs)
        <li>
            {{ $mhs->Nama }} |
            NPM: {{ $mhs->NPM }} |
            Prodi: {{ $mhs->{'Program Studi'} }} |
            Fakultas: {{ $mhs->Fakultas }} |
            Semester: {{ $mhs->Semester }}
        </li>

        @endforeach
    </ul>
</body>

</html>