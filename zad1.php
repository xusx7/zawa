<?php

$pol = new mysqli('localhost', 'root', '', 'baza');

if ($pol -> connect_error){

die("Błąd połączenia" . $pol -> connect_error);

}

echo "Połącznir z bazą udane";

$pol->close();

?>