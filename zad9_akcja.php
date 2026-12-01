<?php

$pol = new mysqli('localhost', 'root', '', 'baza');
 
if ($pol->connect_error) {
    die("Błąd połączenia: " . $pol->connect_error);
}

$stmt = $pol->prepare("SELECT * FROM users WHERE username=?");

$stmt->bind_param("s", $username);

$stmt->execute();

$result = $stmt->get_result();
 
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo $row["id"] . " - " . $row["username"] . " - " . $row["email"] . "<br>";
    }
} else {
    echo "Nie znaleziono użytkownika.";
}

$stmt->close();

$pol->close();
?>