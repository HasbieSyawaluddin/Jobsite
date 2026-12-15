<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi akun anda</title>
</head>
<body>
    <p>
        Halo <b>{{ $detail['name'] }}</b>
    </p>
    <br>
    <p>Berikut ini adalah data anda:</p>

    <table>
        <tr>
            <td>Terima Kasih telah mendaftar akun pada Jobsite</td>
        </tr>
        <tr>
            <td>Alamat Email Perusahaan</td>
            <td>:</td>
            <td>{{ $detail['email'] }}</td>
        </tr>
        <tr>
            <td>Sebagai</td>
            <td>:</td>
            <td>{{ $detail['role'] }}</td>
        </tr>
        <tr>
            <td>Website</td>
            <td>:</td>
            <td>{{ $detail['website'] }}</td>
        </tr>
        <tr>
            <td>Tanggal Registrasi</td>
            <td>:</td>
            <td>{{ $detail['datetime'] }}</td>
        </tr>
        <br><br><br>
        <center>
            <h3>Klik di bawah ini untuk verifikasi akun anda :</h3>
            <a href="{{ $detail ['url']}}">Verifikasi</a>
        </center>
    </table>
</body>
</html>