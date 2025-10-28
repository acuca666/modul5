<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar mahasiswa</title>
</head>
<body>
    <h2>Daftar mahasiswa</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>Nomor kamar</th>
            <th>Tanggal chekin</th>
            <th>Tanggal chekout</th>
             <th>status pembayaran</th>

</tr>

@foreach($tamu as $tmu)
<tr>
    <td>{{ $tmu->nama}}</td>
    <td>{{ $tmu->nomorkamar }}</td>
    <td>{{ $tmu->tanggalchekin}}</td>
    <td>{{ $tmu->tanggalchekout}}</td>
     <td>{{ $tmu->statuspembayaran}}</td>
</tr>
@endforeach
</table>
</body>
</html>