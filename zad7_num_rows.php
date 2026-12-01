<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$sql = "SELECT * FROM users";
$result = $pol->query($sql);

if ($result->num_rows > 0) {
    echo "Są dane. Liczba rekordów: " . $result->num_rows . "<br>";
} else {
    echo "Brak danych.<br>";
}

$sql = "SELECT * FROM users WHERE id=999";
$result = $pol->query($sql);
 
if ($result->num_rows > 0) {
    echo "Są dane.";
} else {

echo :$sql = "SELECT * FROM users WHERE id=999";
$result = $pol->query($sql);
 
if ($result->num_rows > 0) {
    echo "Są dane.";
} else {
echo "Brak damych dla id=99";
}

$pol -> close();

?>