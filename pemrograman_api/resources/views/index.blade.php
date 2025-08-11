<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f5f5f5;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:hover {
            background: #f1f1f1;
        }
        td:nth-child(1) { background-color: #ffe6e6; } /* Kolom Judul */
        td:nth-child(2) { background-color: #e6ffe6; } /* Kolom Genre */
        td:nth-child(3) { background-color: #e6f7ff; } /* Kolom Sutradara */
        td:nth-child(4) { background-color: #fff0b3; } /* Kolom Tahun Rilis */
        td:nth-child(5) { background-color: #f0e6ff; } /* Kolom Rating */
        p {
            text-align: center;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Daftar Film</h1>

    @if($film->isEmpty())
        <p>Tidak ada film yang tersedia.</p>
    @else
        <table>
            <tr>
                <th>Judul</th>
                <th>Genre</th>
                <th>Sutradara</th>
                <th>Tahun Rilis</th>
                <th>Rating</th>
            </tr>
            @foreach($film as $f)
                <tr>
                    <td>{{ $f->title }}</td>
                    <td>{{ $f->genre }}</td>
                    <td>{{ $f->director }}</td>
                    <td>{{ $f->release_year }}</td>
                    <td>{{ $f->rating }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
