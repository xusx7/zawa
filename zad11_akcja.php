<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
}

$username = $_POST["username"];
 
$sql = "INSERT INTO users (username) VALUES ('$username')";
$pol->query($sql);
 
echo "Dodano użytkownika: " . $username . "<br><br>";

$sql = "SELECT * FROM users";
$result = $pol->query($sql);
 
while ($row = $result->fetch_assoc()) {
    echo $row["id"] . " - " . $row["username"] . "<br>";
}

$pol->close();

?>