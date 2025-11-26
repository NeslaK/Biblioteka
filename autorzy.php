<?php
include 'poloczenia.php';
$autor = "SELECT * FROM autor";
$result = $db->query($autor);

echo "<h2>Autorzy</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Imię</th><th>Naziwsko</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_autor'] . "</td>";
    echo "<td>" . $row['imie'] . "</td>";
    echo "<td>" . $row['nazwisko'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>