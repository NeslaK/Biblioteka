<?php
include 'poloczenia.php';
$wypozyczalnia = "SELECT * FROM wypozyczalnia";
$result = $db->query($wypozyczalnia);

echo "<h2>Wypożyczenia</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Czytelnik</th><th>Książki</th><th>Data Wypożyczenia</th><th>Data zwrotu</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_wypozyczalnia'] . "</td>";
    echo "<td>" . $row['id_czytelnicy'] . "</td>";
    echo "<td>" . $row['id_ksiazki'] . "</td>";
    echo "<td>" . $row['data_wypozyczenia'] . "</td>";
    echo "<td>" . $row['data_zwrotu'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>