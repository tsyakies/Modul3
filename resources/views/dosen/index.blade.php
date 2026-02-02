<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dosen</title>
</head>
<body>
    <h1>Data Dosen</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Dosen</th>
            <th>NIP</th>
        </tr>

        <tr>
            <td>1</td>
            <td>{{ $dosens[0]['nama1'] }}</td>
            <td>{{ $dosens[0]['nip1'] }}</td>
        </tr>
        <tr>
            <td>2</td>
            <td>{{ $dosens[1]['nama2'] }}</td>
            <td>{{ $dosens[1]['nip2'] }}</td>
        </tr>
        <tr>
            <td>3</td>
            <td>{{ $dosens[2]['nama3'] }}</td>
            <td>{{ $dosens[2]['nip3'] }}</td>
        </tr>
    </table>
</body>
</html>
