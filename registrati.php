<?php
require "db.php";
$messaggio = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $cognome = $_POST["cognome"];
    $data_nascita = $_POST["data_nascita"];
    $sesso = $_POST["sesso"];
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Criptiamo la password
    $password_hashata = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO UTENTE (nome, cognome, data_nascita, sesso, email, password) VALUES (:n, :c, :d, :s, :e, :p)");
        $stmt->execute([
            ':n' => $nome,
            ':c' => $cognome,
            ':d' => $data_nascita,
            ':s' => $sesso,
            ':e' => $email,
            ':p' => $password_hashata
        ]);
        $messaggio = "<p style='color:green;'>Registrazione completata! <a href='login.php'>Accedi qui</a></p>";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Errore per email già esistente
            $messaggio = "<p style='color:red;'>Errore: Questa email è già registrata.</p>";
        } else {
            $messaggio = "<p style='color:red;'>Errore: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Registrazione - App Allenamenti</title>
    <style>
        body { font-family: Arial; 
            background: #111; 
            color: #fff; 
            display: flex; 
            justify-content: center; 
            padding: 20px; 
        }
        .box { background: #222; 
            padding: 20px; 
            border-radius: 10px; 
            width: 350px; 
        }
        input,select, 
        button { width: 100%; 
            padding: 10px; 
            margin: 8px 0; 
            border-radius: 5px; 
            border: 1px solid #444; 
            background: #333; 
            color: white; 
            box-sizing: border-box; 
        }
        button { background: #00d1b2; 
            border: none; 
            font-weight: bold; 
            cursor: pointer; 
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Crea Account</h2>
        <?php echo $messaggio; ?>
        <form method="POST">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="cognome" placeholder="Cognome" required>
            <input type="date" name="data_nascita" required>
            <select name="sesso" required>
                <option value="">Sesso</option>
                <option value="M">Maschio</option>
                <option value="F">Femmina</option>
            </select>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Scegli Password" required>
            <button type="submit">Registrati</button>
        </form>
        <p style="text-align:center; font-size: 0.8em;">Hai già un account? <a href="login.php" style="color:#00d1b2;">Accedi</a></p>
    </div>
</body>
</html>