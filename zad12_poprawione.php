<?php
$pol = new mysqli('localhost', 'root', '', 'baza');

$sql = "SELECT * FROM users";
$result = $pol->query($sql);

while ($row = $result->fetch_assoc()) {
    echo $row["usrname"] . "<br>";
}

$sql = "INSERT INTO users (username, email) VALUES (Marek, 'marek@mail.com')";
$polaczenie->query($sql);

$sql = "UPDATE users SET email='zmiana@mail.com'";
$pol->query($sql);

$pol->close();

if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

?>

