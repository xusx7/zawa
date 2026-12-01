<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$sql = "INSERT INTO users (username, email)
VALUES ('Jan', 'jan@mail.com')";

if ($pol->query($sql)) {
    echo "Dodano użytkownika.";
} else {
    echo "Błąd: " . $pol->error;
}

$pol -> close();

?>