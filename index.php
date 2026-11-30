<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Elenco Pokémon</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Dati Pokémon</h2>

    <?php
    $file = fopen('pokemon.csv', 'r');
    $headers = fgetcsv($file, 0, ',');
    $data = [];
    while (($row = fgetcsv($file, 0, ',')) !== false) {
        if (count($row) >= 13) {
            $data[] = [
                '#'          => (int) $row[0],
                'Name'       => (string) trim($row[1]),
                'Type 1'     => (string) trim($row[2]),
                'Type 2'     => (string) trim($row[3]),
                'Total'      => (int) $row[4],
                'HP'         => (int) $row[5],
                'Attack'     => (int) $row[6],
                'Defense'    => (int) $row[7],
                'Sp. Atk'    => (int) $row[8],
                'Sp. Def'    => (int) $row[9],
                'Speed'      => (int) $row[10],
                'Generation' => (int) $row[11],
                'Legendary'  => $row[12]
            ];
        }
    }
    fclose($file);
    ?>

    <table>
        <thead>
            <tr>
                <?php
                $numHeaders = count($headers);
                for ($i = 0; $i < $numHeaders; $i++) {
                    echo "<th>" . htmlspecialchars($headers[$i]) . "</th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $numRows = count($data);
            for ($i = 0; $i < $numRows; $i++) {
                echo "<tr>";
                echo "<td>" . $data[$i]['#'] . "</td>";
                echo "<td>" . htmlspecialchars($data[$i]['Name']) . "</td>";
                echo "<td>" . htmlspecialchars($data[$i]['Type 1']) . "</td>";
                echo "<td>" . htmlspecialchars($data[$i]['Type 2']) . "</td>";
                echo "<td>" . $data[$i]['Total'] . "</td>";
                echo "<td>" . $data[$i]['HP'] . "</td>";
                echo "<td>" . $data[$i]['Attack'] . "</td>";
                echo "<td>" . $data[$i]['Defense'] . "</td>";
                echo "<td>" . $data[$i]['Sp. Atk'] . "</td>";
                echo "<td>" . $data[$i]['Sp. Def'] . "</td>";
                echo "<td>" . $data[$i]['Speed'] . "</td>";
                echo "<td>" . $data[$i]['Generation'] . "</td>";
                echo "<td>" . $data[$i]['Legendary'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>