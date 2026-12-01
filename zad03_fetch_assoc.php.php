<?php

$pol = new mysqli('localhost', 'root', '', 'baza');

if ($pol -> connect_error){

die("Błąd połączenia" . $pol -> connect_error);

}

$sql = "SELECT * FROM  users";

$result = $pol -> query($sql);

while($row = $result -> fetch_assoc()){

echo $row['username'] . " - " . $row["email"] . "<br>";

}

$pol -> close();
?>