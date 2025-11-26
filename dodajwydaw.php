<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nazwa = $_POST['nazwa'];
    $miasto = $_POST['miasto'];

    $sql = "INSERT INTO wydawnictwo (nazwa, miasto) VALUES ('$nazwa, $miasto')";

    if ($db->query($sql)) {
        echo "Nowe wydawnictwo zostało dodane pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nowe Wydawnictwo</h2>
<from method="post">
    Nazwa: <input type="text" name="nazwa" required><br><br>
    Miasto: <input type="text" name="miasto" required><br><br>
    <button type="submit">Dodaj Wydawnictwo</button>
</from>