<?php
require "db.php";
session_start();

if (isset($_SESSION["id_utente"])) {
    header("Location: index.php");
    exit;
}

$errore = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // trim() rimuove eventuali spazi inseriti per errore prima o dopo l'email
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // Cerchiamo l'utente
    $stmt = $conn->prepare("SELECT id_utente, password FROM UTENTE WHERE email = :e");
    $stmt->execute([":e" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // L'utente esiste, ora verifichiamo la password
        if (password_verify($password, $user["password"])) {
            session_regenerate_id();
            $_SESSION["id_utente"] = $user["id_utente"];
            header("Location: index.php");
            exit;
        } else {
            // La password nel DB non corrisponde a quella inserita
            $errore = "Password errata per l'utente $email.";
        }
    } else {
        // L'email non esiste nel DB
        $errore = "Nessun utente trovato con questa email.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: sans-serif;
            background: #111;
            color: #fff;
            display: flex;
            justify-content: center;
            padding-top: 60px;
        }

        .box {
            background: #222;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            border: 1px solid #444;
        }

        input,
        button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #444;
            background: #333;
            color: #fff;
            box-sizing: border-box;
        }

        button {
            background: #00d1b2;
            cursor: pointer;
            border: none;
            font-weight: bold;
        }

        .error {
            color: #ff4757;
            font-size: 0.9em;
            text-align: center;
        }
    </style>
</head>

<body>
    <div>
        <div class="box">
            <h2>Accedi</h2>
            <?php if ($errore): ?>
                <p class="error"><?php echo $errore; ?></p> <?php endif; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Entra</button>
            </form>

        </div>
        <p style="text-align:center; font-size: 0.8em; margin-top: 15px;">
            Non hai un account? <a href="registrati.php" style="color:#00d1b2;">Registrati qui</a>
        </p>
    </div>

</body>

</html>