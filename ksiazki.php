<?php
include 'poloczenia.php';
$ksiazki = "SELECT * FROM ksiazki";
$result = $db->query($ksiazki);

echo "<h2>Lista książek</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Tytuł</th><th>Wydawnictwo</th><th>Gatunek</th><th>Rok wydania</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_ksiazki'] . "</td>";
    echo "<td>" . $row['tytul'] . "</td>";
    echo "<td>" . $row['id_wydawnictwo'] . "</td>";
    echo "<td>" . $row['id_gatunek'] . "</td>";
    echo "<td>" . $row['rok_wydania'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>