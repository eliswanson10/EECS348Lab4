<!DOCTYPE html>

<html>

<head>

    <title>Multiplication Table</title>

    <style>

        table {

            border-collapse: collapse;

            margin-top: 15px;

        }

        th, td {

            border: 1px solid black;

            padding: 6px 10px;

            text-align: right;

        }

        th {

            background-color: #f0f0f0;

        }

    </style>

</head>

<body>

    <h1>Multiplication Table</h1>

 

    <?php

    if (isset($_GET['tableSize'])) {

        $number = intval($_GET['tableSize']);

 

        if ($number > 0) {

            echo "<table>";

           

            // Header row

            echo "<tr><th></th>";

            for ($col = 1; $col <= $number; $col++) {

                echo "<th>$col</th>";

            }

            echo "</tr>";

           

            // Rows

            for ($row = 1; $row <= $number; $row++) {

                echo "<tr>";

                echo "<th>$row</th>"; // row header

                for ($col = 1; $col <= $number; $col++) {

                    $result = $row * $col;

                    echo "<td>$result</td>";

                }

                echo "</tr>";

            }

           

            echo "</table>";

        } else {

            echo "<p>Please enter a positive number.</p>";

        }

    } else {

        echo "<p>No table size provided.</p>";

    }

    ?>

</body>

</html>
