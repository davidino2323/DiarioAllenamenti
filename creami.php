<?php
require "db.php";
// Creiamo un utente pulito
$email = "mario@gmail.com";
$pass = "admin"; // La password che userai nel form
$hash = password_hash($pass, PASSWORD_DEFAULT);

$conn->exec("DELETE FROM UTENTE WHERE email = '$email'"); // Puliamo il vecchio
$sql = "INSERT INTO UTENTE (nome, cognome, data_nascita, sesso, email, password) 
        VALUES ('Mario', 'Rossi', '1990-01-01', 'M', '$email', '$hash')";
$conn->exec($sql);

echo "FATTO! Ora vai su login.php e usa:<br>Email: <b>mario@gmail.com</b><br>Password: <b>admin</b>";
?>