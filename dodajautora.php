<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];

    $sql = "INSERT INTO autor (imie, nazwisko) VALUES ('$imie, $nazwisko')";

    if ($db->query($sql)) {
        echo "Nowy autor został dodany pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nowego Autora</h2>
<from method="post">
    Imię: <input type="text" name="imie" required><br><br>
    Nazwisko: <input type="text" name="nazwisko" required><br><br>
    <button type="submit">Dodaj Autora</button>
</from>