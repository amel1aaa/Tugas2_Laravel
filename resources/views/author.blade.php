<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penulis Ku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaf7ea;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #1e7b1e;
            padding: 20px 0;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th {
            background-color: #2e8b57;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f7fff7;
        }
        tr:hover {
            background-color: #d6f5d6;
        }
        img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #c6e6c6;
        }
        footer {
            text-align: center;
            color: #666;
            font-size: 14px;
            padding: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h1>✨ Daftar Penulis Indonesia ✨</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nama Penulis</th>
                <th>Biografi Singkat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($authors as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td><img src="{{ $a->photo }}" alt="{{ $a->name }}"></td>
                <td><strong>{{ $a->name }}</strong></td>
                <td>{{ $a->bio }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        © {{ date('Y') }} Amelia Ardhana Riswadi - Politeknik Negeri Sriwijaya ✨
    </footer>
</body>
</html>
