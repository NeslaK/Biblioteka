<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_czytelnicy = $_POST['id_czytelnicy'];
    $id_ksiazki = $_POST['id_ksiazki'];
    $data_wypozyczenia = $_POST['data_wypozyczenia'];
    $data_zwrotu = $_POST['data_zwrotu'];

    $sql = "INSERT INTO wypozyczalnia (id_czytelnicy, id_ksiazki, data_wypozyczenia, data_zwrotu) VALUES ('$id_czytelnicy, $id_ksiazki, $data_wypozyczenia, $data_zwrotu')";

    if ($db->query($sql)) {
        echo "Nowa wypożyczenie zostało dodane pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nowe Wypożyczenie</h2>
<from method="post">
    Czytelnik: <input type="text" name="id_czytelnicy" required><br><br>
    Książka: <input type="text" name="id_ksiazki" required><br><br>
    Data Wypożyczenia: <input type="text" name="data_wypozyczenia" required><br><br>
    Data Zwrotu: <input type="text" name="data_zwrotu" required><br><br>
    <button type="submit">Dodaj wypożyczenie</button>
</from>