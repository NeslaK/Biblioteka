<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];

    $sql = "INSERT INTO czytelnicy (imie, nazwisko, email, telefon) VALUES ('$imie, $nazwisko, $email, $telefon')";

    if ($db->query($sql)) {
        echo "Nowy czytelnik został dodany pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nowego Czytelnika</h2>
<from method="post">
    Imię: <input type="text" name="imie" required><br><br>
    Nazwisko: <input type="text" name="nazwisko" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Telefon: <input type="text" name="telefon" required><br><br>
    <button type="submit">Dodaj czytelnika</button>
</from>