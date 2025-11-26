<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nazwa = $_POST['nazwa'];

    $sql = "INSERT INTO gatunek (nazwa) VALUES ('$nazwa')";

    if ($db->query($sql)) {
        echo "Nowy gatunek został dodany pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nowy Gatunek</h2>
<from method="post">
    Nazwa gatunku: <input type="text" name="nazwa" required><br><br>
    <button type="submit">Dodaj Gatunek</button>
</from>