<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kecamatan DIY</title>
    <style>
        table {
            border-collapse: collapse;
            width: 40%;
            margin: 20px auto;
            border: 2px solid pink;
        }
        th, td {
            border: 1px solid pink;
            padding: 6px 10px;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        th {
            background-color: #ffc0cb; /* pink background */
            color: #800000; /* dark red text for contrast */
        }
        td:nth-child(2) {
            text-align: left;
            padding-left: 10px;
        }
        tbody tr:nth-child(odd) {
            background-color: #ffe4e1; /* light pink for odd rows */
        }
        tbody tr:nth-child(even) {
            background-color: #fff0f5; /* lighter pink for even rows */
        }
    </style>
</head>
<body>

<table>
    <thead>
        <tr>
            <th>Nomor</th>
            <th>Kecamatan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $kecamatanList = [
            "Gamping",
            "Godean",
            "Moyudan",
            "Minggir",
            "Seyegan",
            "Mlati",
            "Depok",
            "Berbah",
            "Prambanan",
            "Kalasan",
            "Ngemplak",
            "Nglik",
            "Sleman",
            "Tempel",
            "Turi",
            "Pakem",
            "Cangkringan"
        ];

        foreach ($kecamatanList as $index => $kecamatan) {
            echo "<tr>";
            echo "<td>" . ($index + 1) . "</td>";
            echo "<td>" . $kecamatan . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
