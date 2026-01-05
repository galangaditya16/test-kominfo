<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Filter Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        #searchInput {
            /* Gaya untuk kotak pencarian */
            padding: 12px 20px 12px 40px;
            /* Menambahkan ruang untuk ikon pencarian jika ada */
            margin-bottom: 12px;
            border: 1px solid #ddd;
            width: 100%;
            box-sizing: border-box;
            /* Memastikan padding tidak menambah lebar total */
            font-size: 16px;
        }

        table {
            border-collapse: collapse;
            /* Menggabungkan garis batas sel */
            width: 100%;
            border: 1px solid #ddd;
        }

        th,
        td {
            text-align: left;
            padding: 12px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            /* Warna latar belakang selang-seling */
            background-color: #f2f2f2;
        }

        tr:hover {
            /* Efek hover pada baris */
            background-color: #f1f1f1;
        }

        thead th {
            /* Gaya untuk header tabel */
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>

<body>

    <h2>Daftar Pokemon</h2>
    <select name="cars" id="searchInput">
        <option value="ALL ">ALL</option>
        <option value="Heavy">Heavy</option>
        <option value="Medium">Medium</option>
        <option value="Light">Light</option>
    </select>
    <table id="userTable">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Base Experience</th>
                <th>Berat</th>
                <th>Ability</th>
                <th>Gamabar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ( $pokemons as $pokemon )
                <tr>
                    <td>{{ $pokemon->pokemon->first()->name }}</td>
                    <td>{{ $pokemon->pokemon->first()->name }}<</td>
                    <td><img src="URL_GAMBAR_BENDERA_UK" alt="Bendera UK">
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>

    <script src="script.js"></script>
</body>

</html>
