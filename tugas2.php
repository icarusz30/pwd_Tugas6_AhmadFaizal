<?php
echo "<table border cellpadding cellspacing>";

echo "<tr>";
echo "<th bgcolor='white'>bilangan</th>";
for ($i = 1 ; $i <= 10; $i++) {
    echo "<th bgcolor='green'>$i</th>";
}
echo "</tr>";

for ($row = 1; $row <= 10; $row++) {

    echo "<tr>";

    echo "<th bgcolor='green'>$row</th>";

    for ($col = 1; $col <= 10; $col++) {
        $hasil = $row * $col;

        if ($hasil % 2 == 0) {
            echo "<td bgcolor='cyan'>$hasil</td>";
        } else {
            echo "<td bgcolor='yellow'>$hasil</td>";
        }
    }

    echo "</tr>";
}

echo "</table>";
?>
