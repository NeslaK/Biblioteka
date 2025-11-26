<?php
require_once 'poloczenia.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tytul = $_POST['tytul'];
    $id_wydawnictwo = $_POST['id_wydawnictwo'];
    $id_gatunek = $_POST['id_gatunek'];
    $rok_wydania = $_POST['rok_wydania'];

    $sql = "INSERT INTO ksiazki (tytul, id_wydawnictwo, id_gatunek, rok_wydania) VALUES ('$tytul, $id_wydawnictwo, $id_gatunek, $rok_wydania')";

    if ($db->query($sql)) {
        echo "Nowa książka została dodana pomyślnie.";
    } else {
        echo "<p>Błąd: " . $db->error . "</p>";
    }
}
?>

<h2>Dodaj Nową Książkę</h2>
<from method="post">
    Tytuł: <input type="text" name="tytul" required><br><br>
    Wydawnictwo: <input type="text" name="id_wydawnictwo" required><br><br>
    Gatunek: <input type="text" name="id_gatunek" required><br><br>
    Rok Wydania: <input type="text" name="rok_wydania" required><br><br>
    <button type="submit">Dodaj książkę</button>
</from>