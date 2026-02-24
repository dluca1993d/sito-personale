<?php
// QUESTO FILE (salva_contatto.php) SERVE PER SALVARE I DATI CHE L'UTENTE INVIA TRAMITE IL FORM:
// utente compila form -> preme INVIA -> i dati arrivano in salva_contatto.php -> PHP li sanifica -> li salva nel database

// Quando l'utente preme "INVIA", PHP apre salva_contatto.php, non passa per config.php. Quindi se non si include la pag che permette di connettere PHP a DB non si otterra nulla
include 'config.php';

// Quando l'utente digita nel form e preme "INVIA":
// htmlspecialchars sanifica i dati e evita che un utente inserisca codice malevolo
// $_POST raccoglie i dati inviati dal form
$nome_form = htmlspecialchars($_POST["nome"]);
$cognome_form = htmlspecialchars($_POST["cognome"]);
$nome_azienda_form = htmlspecialchars($_POST["nome_azienda"]);
$email_form= htmlspecialchars($_POST["email"]);
$telefono_form= htmlspecialchars($_POST["telefono"]);
$messaggio_form= htmlspecialchars($_POST["messaggio"]);

// PREPARAZIONE ED ESECUZIONE QUERY IN 2 PASSAGGI (?->VALORE) PER IMPEDIRE ATTACCHI DI SQL INJECTION

// Il try/catch prova ad eseguire la query: se va bene mostra successo, se va storto intercetta l'errore senza far crashare la pagina
try {
    // 1- Preparo la query con i segnaposto ?
    // INSERT INTO: richiesta SQL che dice al database di inserire una nuova riga nella tabella contatti
    // $stmt: variabile PHP che contiene la query preparata ma non ancora eseguita
    $stmt = $pdo->prepare(
        "INSERT INTO contatti (nome, cognome, nome_azienda, email, telefono, messaggio, data_invio) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())"
    );

    // 2- Eseguo la query sostituendo i ? con i valori reali nell'ordine corretto
    // NOW() viene gestito direttamente dal database, non passa dall'array
    $stmt->execute([
        $nome_form,
        $cognome_form,
        $nome_azienda_form,
        $email_form,
        $telefono_form,
        $messaggio_form
    ]);

    // Reindirizza l'utente a Contatti.php facendo vedere un messaggio di successo, passando il parametro successo=1 nell'URL
    header("Location: Contatti.php?successo=1");

} catch (PDOException $e) {
    // Se qualcosa va storto (es. database non raggiungibile) intercetta l'errore
    echo "Errore nell'invio!";
}

?>