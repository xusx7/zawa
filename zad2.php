<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol -> connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$sql = "SELECT * FROM users";

$result = $pol->query($sql);

if ($result) {
    echo "Zapytanie wykonane poprawnie.";
} else {
    echo "Błąd zapytania: " . $pol->error;
}

$pol -> close();

?>
