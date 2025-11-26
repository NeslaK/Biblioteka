<?php
include 'poloczenia.php';
$gatunek = "SELECT * FROM gatunek";
$result = $db->query($gatunek);

echo "<h2>Gatunki</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Nazwa</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_gatunek'] . "</td>";
    echo "<td>" . $row['nazwa'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>