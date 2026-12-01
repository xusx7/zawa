<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$sql = "UPDATE users SET email='nowy@mail.com'
WHERE id=1";

$pol->query($sql);

echo "Zmieniono rekordów: " . $pol -> affected_rows;

?>