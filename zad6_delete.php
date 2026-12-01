<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$sql = "DELETE FROM users WHERE id=1";
$pol -> query($sql);

echo "Usunięto rekordów: " . $pol->affected_rows;
$pol->close();

?>