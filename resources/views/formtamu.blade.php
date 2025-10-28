<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form daftar tamu</title>
</head>
<body>
    <h2>Input data tamu</h2>
<form action="/simpantamu" method="POST">

@csrf
    
<label>Nama:</label><br>
<input type="text" name="nama"><br><br>

<label>nomor kamar:</label><br>
<input type="text" name="nomorkamar"><br><br>

<label>tanggal chek in:</label><br>
<input type="date" name="tanggalchekin"><br><br>

<label>tanggal chek out:</label><br>
<input type="date" name="tanggalchekout"><br><br>

<label>status pembayaran:</label><br>
<input type="text" name="statuspembayaran"><br><br>

<button type="submit">Simpan</button>
</form>

</body>
</html>