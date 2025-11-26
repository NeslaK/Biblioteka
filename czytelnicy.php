<?php
include 'poloczenia.php';
$czytelnicy = "SELECT * FROM czytelnicy";
$result = $db->query($czytelnicy);

echo "<h2>Lista czytelników</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Imię</th><th>Nazwisko</th><th>Email</th><th>Telefon</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_czytelnika'] . "</td>";
    echo "<td>" . $row['imie'] . "</td>";
    echo "<td>" . $row['nazwisko'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['telefon'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$db->close();
?>