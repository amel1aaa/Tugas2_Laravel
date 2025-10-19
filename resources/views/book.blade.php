<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Daftar Buku Indonesia</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e8f5e9;
            color: #2e7d32;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #1b5e20;
            margin-top: 40px;
            font-size: 2.2em;
        }

        table {
            border-collapse: collapse;
            width: 85%;
            margin: 40px auto;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background-color: #2e7d32;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px;
            font-size: 0.95em;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #c8e6c9;
            text-align: center;
            color: #33691e;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #f1f8e9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* 🔹 Styling untuk gambar cover */
        img {
            width: 100px;         /* ukuran gambar disesuaikan */
            height: auto;         /* biar proporsi tetap bagus */
            border-radius: 8px;   /* sudut gambar melengkung */
            object-fit: cover;    /* biar nggak gepeng */
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: transform 0.2s ease-in-out;
        }

        img:hover {
            transform: scale(1.1); /* efek zoom saat hover */
        }

        footer {
            text-align: center;
            padding: 15px 0;
            color: #558b2f;
            font-size: 0.9em;
            background-color: #c8e6c9;
            margin-top: 30px;
        }

        .emoji {
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <h1>📚 Daftar Buku 📚</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Cover</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Penulis</th>
            <th>Genre</th>
        </tr>

        @forelse ($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>
                    @if($book->cover_photo)
                        <img src="{{ $book->cover_photo }}" alt="Cover Buku">
                    @else
                        <em>Tidak ada cover</em>
                    @endif
                </td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->description }}</td>
                <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                <td>{{ $book->stock }}</td>
                <td>{{ $book->author->name ?? 'Tidak ada penulis' }}</td>
                <td>{{ $book->genre->name ?? 'Tidak ada genre' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center;">Belum ada data buku.</td>
            </tr>
        @endforelse
    </table>

    <footer>
        © 2025 Amelia Ardana Riswadi - Politeknik Negeri Sriwijaya ✨
    </footer>
</body>
</html>
