# 📋 Diario Allenamenti — Documentazione del Progetto

## Descrizione generale

**Diario Allenamenti** è un'applicazione web sviluppata in PHP che permette agli utenti di registrarsi, autenticarsi e tenere traccia delle proprie sessioni di allenamento. Ogni utente può scegliere un esercizio da un catalogo, indicare il numero di ripetizioni e la data, salvando così il proprio storico allenamenti nel database.

---

## Tecnologie utilizzate

| Tecnologia | Versione consigliata | Ruolo nel progetto |
|---|---|---|
| **PHP** | 7.4+ | Linguaggio backend per tutta la logica applicativa |
| **MySQL** | 5.7+ | Database relazionale per la persistenza dei dati |
| **PDO** (PHP Data Objects) | — | Interfaccia di accesso al database, inclusa in PHP |
| **HTML5 / CSS3** | — | Struttura e stile delle pagine (inline nel PHP) |
| **Apache / XAMPP** | — | Server web locale per eseguire PHP e MySQL |

---

## Struttura dei file

```
diarioallenamenti/
│
├── db.php              → Connessione al database
├── creami.php          → Script per creare un utente di test
├── login.php           → Pagina di accesso
├── logout.php          → Distruzione della sessione e redirect
├── registrati.php      → Pagina di registrazione nuovo utente
├── index.php           → Dashboard principale (protetta da sessione)
└── salva_sessioni.php  → Logica di salvataggio dell'allenamento
```

---

## Struttura del Database

Il database si chiama `diarioallenamenti` e si aspetta le seguenti tabelle:

### Tabella `UTENTE`

| Campo | Tipo | Note |
|---|---|---|
| `id_utente` | INT (PK, AUTO_INCREMENT) | Chiave primaria |
| `nome` | VARCHAR | Nome dell'utente |
| `cognome` | VARCHAR | Cognome dell'utente |
| `data_nascita` | DATE | Data di nascita |
| `sesso` | CHAR(1) | 'M' o 'F' |
| `email` | VARCHAR (UNIQUE) | Usata per il login |
| `password` | VARCHAR | Hash bcrypt generato da `password_hash()` |

### Tabella `ESERCIZIO`

| Campo | Tipo | Note |
|---|---|---|
| `id_esercizio` | INT (PK, AUTO_INCREMENT) | Chiave primaria |
| `nome_esercizio` | VARCHAR | Nome dell'esercizio (es. "Panca Piana") |

### Tabella `SESSIONE`

| Campo | Tipo | Note |
|---|---|---|
| `id_sessione` | INT (PK, AUTO_INCREMENT) | Chiave primaria |
| `data` | DATE | Data dell'allenamento (non può essere passata) |
| `reps` | INT | Numero di ripetizioni eseguite |
| `id_utente` | INT (FK → UTENTE) | Riferimento all'utente |
| `id_esercizio` | INT (FK → ESERCIZIO) | Riferimento all'esercizio |

---

## Descrizione dei file

### `db.php` — Connessione al Database

Stabilisce la connessione al database MySQL tramite **PDO**. Imposta la modalità di gestione degli errori su `ERRMODE_EXCEPTION`, in modo che eventuali errori SQL generino eccezioni PHP catturabili con `try/catch`.

```php
$conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

Viene incluso con `require "db.php"` in quasi tutti gli altri file.

**Configurazione di default:**
- Host: `localhost`
- Database: `diarioallenamenti`
- Utente MySQL: `root`
- Password MySQL: *(vuota — tipico di XAMPP in locale)*

---

### `creami.php` — Script di Seeding (Utente di Test)

Script di utilità da eseguire una sola volta per creare un utente di test nel database. Elimina prima l'eventuale utente precedente con la stessa email, poi inserisce un nuovo record con password hashata.

**Credenziali create:**
- Email: `mario@gmail.com`
- Password: `admin`

---

### `registrati.php` — Registrazione Utente

Presenta un form HTML per la creazione di un nuovo account. Alla sottomissione (metodo `POST`):

1. Raccoglie i dati dal form: nome, cognome, data di nascita, sesso, email, password.
2. Cripta la password con `password_hash($password, PASSWORD_DEFAULT)`.
3. Inserisce il record nella tabella `UTENTE` tramite una **prepared statement PDO**.
4. Gestisce l'errore PDO con codice `23000` per segnalare all'utente che l'email è già registrata.

---

### `login.php` — Autenticazione Utente

Gestisce il flusso di accesso:

1. Se l'utente è già loggato (sessione attiva), viene rediretto direttamente a `index.php`.
2. Alla sottomissione del form:
   - Cerca l'utente per email tramite prepared statement.
   - Verifica la password con `password_verify()`, che confronta la stringa inserita con l'hash bcrypt salvato nel DB.
   - Se corretta: chiama `session_regenerate_id()` (protezione da **session fixation**), salva `$_SESSION["id_utente"]` e fa un redirect a `index.php`.
   - In caso di errore mostra messaggi distinti: "email non trovata" oppure "password errata".

---

### `logout.php` — Disconnessione

Avvia la sessione, la distrugge completamente con `session_destroy()` e fa un redirect al login. Non ha interfaccia grafica.

---

### `index.php` — Dashboard Principale

Pagina protetta: se `$_SESSION["id_utente"]` non è impostato, reindirizza immediatamente a `login.php`.

Funzionalità:
- Recupera e mostra nome, cognome e sesso dell'utente loggato dalla tabella `UTENTE`.
- Visualizza messaggi di feedback (`status=ok` oppure `status=errore`) tramite parametri GET passati dopo il salvataggio.
- Mostra un form per registrare un allenamento con:
  - **Data** (precompilata con la data odierna, non permette date passate tramite attributo `min`).
  - **Esercizio** (select popolata dinamicamente leggendo tutti i record dalla tabella `ESERCIZIO`).
  - **Ripetizioni** (campo numerico libero).
- Il form invia i dati via `POST` a `salva_sessioni.php`.
- Contiene il link per il logout.

---

### `salva_sessioni.php` — Salvataggio Allenamento

Backend puro (nessuna interfaccia grafica). Logica:

1. Verifica che l'utente sia autenticato, altrimenti fa un redirect al login.
2. Controlla che la data inserita non sia precedente alla data odierna (validazione lato server, in aggiunta a quella lato client).
3. Inserisce la sessione nella tabella `SESSIONE` tramite prepared statement.
4. Redirect a `index.php?status=ok` in caso di successo, o `index.php?status=errore` in caso di eccezione PDO.

---

## Flusso applicativo

```
[Utente non loggato]
        ↓
   login.php  ←──────────── registrati.php
        ↓ (credenziali ok)
   index.php (Dashboard)
        ↓ (compila il form)
   salva_sessioni.php
        ↓
   index.php?status=ok  (o errore)
        ↓
   logout.php → login.php
```

---

## Sicurezza implementata

| Misura | Dove | Dettaglio |
|---|---|---|
| **Hashing password** | `registrati.php`, `creami.php` | `password_hash()` con bcrypt |
| **Verifica password** | `login.php` | `password_verify()` — mai comparazione diretta |
| **Prepared Statements** | Tutti i file con query | Previene SQL Injection |
| **Session Regeneration** | `login.php` | `session_regenerate_id()` contro session fixation |
| **Protezione pagine** | `index.php`, `salva_sessioni.php` | Check su `$_SESSION["id_utente"]` |
| **Validazione data lato server** | `salva_sessioni.php` | Controllo che la data non sia nel passato |

---

## Come avviare il progetto in locale

1. Installare **XAMPP** (o equivalente: WAMP, MAMP, Laragon).
2. Avviare i moduli **Apache** e **MySQL** dal pannello di controllo.
3. Copiare la cartella del progetto in `htdocs/diarioallenamenti/`.
4. Aprire **phpMyAdmin** (`http://localhost/phpmyadmin`) e creare il database `diarioallenamenti`.
5. Creare le tabelle `UTENTE`, `ESERCIZIO` e `SESSIONE` con la struttura descritta sopra.
6. Popolare la tabella `ESERCIZIO` con qualche esercizio di esempio.
7. Aprire nel browser `http://localhost/diarioallenamenti/creami.php` per creare l'utente di test.
8. Accedere su `http://localhost/diarioallenamenti/login.php` con `mario@gmail.com` / `admin`.

---

## Note e possibili miglioramenti futuri

- Aggiungere **visualizzazione dello storico** delle sessioni nella dashboard.
- Implementare la **validazione dei dati** più robusta lato server (es. reps > 0, formato data).
- Aggiungere un sistema di **reset password** via email.
- Abilitare **HTTPS** prima di qualsiasi deploy in produzione.
