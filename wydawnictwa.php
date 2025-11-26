<?php
include 'poloczenia.php';
$wydawnictwo = "SELECT * FROM wydawnictwo";
$result = $db->query($wydawnictwo);

echo "<h2>Wydawnictwa</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Nazwa</th><th>Miasto</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_wydawnictwo'] . "</td>";
    echo "<td>" . $row['nazwa'] . "</td>";
    echo "<td>" . $row['miasto'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>