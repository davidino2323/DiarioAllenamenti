<?php
require "db.php";
session_start();

if (!isset($_SESSION["id_utente"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_utente = $_SESSION["id_utente"];
    $data = $_POST['data'];
    $oggi = date('Y-m-d');

    if ($data < $oggi) {
        header("Location: dashboard.php?status=errore");
        exit;
    }
    $id_es = $_POST["id_esercizio"];
    $reps = $_POST["reps"];

    try {
        $stmt = $conn->prepare("INSERT INTO SESSIONE (data, reps, id_utente, id_esercizio) VALUES (:d, :r, :u, :e)");
        $stmt->execute([
            ":d" => $data,
            ":r" => $reps,
            ":u" => $id_utente,
            ":e" => $id_es
        ]);
        
        // Successo: rimandiamo a index.php con parametro status=ok
        header("Location: index.php?status=ok");
        exit;

    } catch (PDOException $e) {
        // Errore: rimandiamo a index.php con parametro status=errore
        header("Location: index.php?status=errore");
        exit;
    }
}