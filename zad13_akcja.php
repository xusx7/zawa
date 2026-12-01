<?php

$username = $_POST["username"];
$email = $_POST["email"];
 
$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$stmt = $pol->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$stmt->close();

$sql = "UPDATE users SET email='nowy@mail.com' WHERE id=2";

$pol->query($sql);

$sql = "DELETE FROM users WHERE username='test'";

$pol->query($sql);

$sql = "SELECT * FROM users";
$result = $pol->query($sql);
 
if ($result->num_rows > 0) {
    echo "Liczba użytkowników: " . $result->num_rows . "<br>";
    while ($row = $result->fetch_assoc()) {
        echo $row["id"] . " - " . $row["username"] . " - " . $row["email"] . "<br>";
    }
} else {
    echo "Brak danych.";
}


$pol->close();
?>