<?php
require "db.php";
session_start();
// PROTEZIONE: Se non è loggato, torna al login
if (!isset($_SESSION["id_utente"])) {
    header("Location: login.php");
    exit;
    
}
// RECUPERO DATI UTENTE
$stmt = $conn->prepare("SELECT nome, cognome, sesso FROM UTENTE WHERE id_utente = :id");
$stmt->execute([':id' => $_SESSION["id_utente"]]);
$utente = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    
    <meta charset="UTF-8">
    <title>Dashboard - App Allenamenti</title>
    <style>
        body { font-family: Arial; background: #111; color: #fff; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: #222; padding: 20px; border-radius: 10px; }
        .user-info { border-bottom: 1px solid #444; margin-bottom: 20px; padding-bottom: 10px; color: #00d1b2; }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #444; background: #333; color: white; box-sizing: border-box; }
        button { background: #00d1b2; border: none; font-weight: bold; cursor: pointer; }
        .msg { padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 10px; }
        .success { background: #2ecc71; color: white; }
        .error { background: #e74c3c; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="user-info">
        Benvenuto, <b><?php echo $utente['nome'] . " " . $utente['cognome']; ?></b> (<?php echo $utente['sesso']; ?>)
    </div>

    <h3>Registra Allenamento</h3>

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'ok'): ?>
            <div class="msg success">Allenamento salvato con successo!</div>
        <?php elseif ($_GET['status'] == 'errore'): ?>
            <div class="msg error">Errore nel salvataggio. Riprova.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="salva_sessioni.php">
        <label>Data:</label>
        <input type="date" name="data" required value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">

        <label>Esercizio:</label>
        <select name="id_esercizio" required>
            <option value="">Scegli esercizio...</option>
            <?php
            $query = $conn->query("SELECT * FROM ESERCIZIO");
            while($es = $query->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$es['id_esercizio']}'>{$es['nome_esercizio']}</option>";
            }
            ?>
        </select>

        <label>Ripetizioni:</label>
        <input type="number" name="reps" placeholder="Esempio: 10" required>

        <button type="submit">Invia Allenamento</button>
    </form>
    
    <a href="logout.php" style="display:block; text-align:center; color:#888; text-decoration:none; margin-top:15px;">Esci</a>
</div>
</body>
</html>