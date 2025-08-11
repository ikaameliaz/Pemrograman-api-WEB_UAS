<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

    <h2>Daftar Film</h2>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Genre</th>
                <th>Sutradara</th>
                <th>Tahun Rilis</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            @foreach($film as $f)
                <tr>
                    <td>{{ $f->title }}</td>
                    <td>{{ $f->genre }}</td>
                    <td>{{ $f->director }}</td>
                    <td>{{ $f->release_year }}</td>
                    <td>{{ $f->rating }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
