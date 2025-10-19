<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Genre Buku</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e8f5e9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 128, 0, 0.2);
            overflow: hidden;
        }

        h1 {
            text-align: center;
            color: #2e7d32;
            background-color: #a5d6a7;
            margin: 0;
            padding: 20px;
            font-size: 28px;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 14px 18px;
            border-bottom: 1px solid #c8e6c9;
        }

        th {
            background-color: #388e3c;
            color: white;
            font-size: 16px;
        }

        tr:hover {
            background-color: #f1f8e9;
            transition: 0.2s;
        }

        td {
            color: #2e7d32;
            vertical-align: top;
        }

        .footer {
            text-align: center;
            padding: 12px;
            background-color: #a5d6a7;
            color: #1b5e20;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
        <h1> 📚 Daftar Genre Buku 📚 </h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Genre</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($genres as $index => $genre)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $genre->name }}</td>
                    <td>{{ $genre->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="footer">
            &copy; {{ date('Y') }} Amelia Ardhana Riswadi — Politeknik Negeri Sriwijaya ✨
        </div>
    </div>

</body>
</html>