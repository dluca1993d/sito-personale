<?php
// -------------------API REST------------------------------------

// Viene indicato al browser che verrà restituito JSON e non HTML
header('Content-Type: application/json');

// Viene inclusa la connessione al database
// Il percorso è '../config.php' perché ci si trova dentro la cartella 'api'
// quindi bisogna risalire di un livello con '..'
include '../config.php';

// Viene letto il metodo HTTP della richiesta (GET, POST, PUT, DELETE)
$metodo = $_SERVER['REQUEST_METHOD'];

//------GET------- LEGGE: si apre un app per vedere i progetti -> GET va nel database, prende tutti i progetti e li restituisce in JSON.
if ($metodo == 'GET') {
    // Viene eseguita la query per leggere tutti i progetti dal database
    $stmt = $pdo->query("SELECT * FROM progetti");
    // Vengono presi tutti i risultati e messi in un array PHP
    // PDO::FETCH_ASSOC restituisce solo chiave=>valore senza duplicati numerici
    $progetti = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // L'array PHP viene convertito in formato JSON e restituito al client
    echo json_encode($progetti);


//-----POST-----CREA: voglio aggiungere un nuovo progetto -> POST riceve i dati del nuovo progetto in JSON, li salva nel database. Il progetto appare automaticamente ovunque.
} elseif ($metodo == 'POST') {
    // Vengono letti i dati JSON in arrivo dal client
    // file_get_contents('php://input') legge il corpo grezzo della richiesta
    // json_decode lo converte in array PHP
    $dati = json_decode(file_get_contents('php://input'), true);
    // Vengono estratti i singoli campi dai dati ricevuti
    $titolo = $dati['titolo'];
    $descrizione = $dati['descrizione'];
    $tecnologie = $dati['tecnologie'];
    $immagine = $dati['immagine'];
    $video = $dati['video'];
    $link_github = $dati['link_github'];
    // Viene preparata ed eseguita la query per inserire il nuovo progetto
    // I ? vengono sostituiti con i valori reali per prevenire SQL Injection
    $stmt = $pdo->prepare(
        "INSERT INTO progetti (titolo, descrizione, tecnologie, immagine, video, link_github) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$titolo, $descrizione, $tecnologie, $immagine, $video, $link_github]);
    // Viene restituito un messaggio di successo in JSON
    echo json_encode(["messaggio" => "Progetto aggiunto con successo!"]);


//-----PUT--------MODIFICA:ho scritto male la descrizione di un progetto?-> PUT riceve i dati aggiornati e sovrascrive il progetto esistente nel database.
} elseif ($metodo == 'PUT') {
    // Vengono letti i dati JSON in arrivo dal client
    $dati = json_decode(file_get_contents('php://input'), true);
    // Vengono estratti i singoli campi dai dati ricevuti
    $id = $dati['id'];
    $titolo = $dati['titolo'];
    $descrizione = $dati['descrizione'];
    $tecnologie = $dati['tecnologie'];
    $immagine = $dati['immagine'];
    $video = $dati['video'];
    $link_github = $dati['link_github'];
    // Viene preparata ed eseguita la query per modificare il progetto con l'id specificato
    $stmt = $pdo->prepare(
        "UPDATE progetti SET titolo=?, descrizione=?, tecnologie=?, immagine=?, video=?, link_github=? 
        WHERE id=?");
    $stmt->execute([$titolo, $descrizione, $tecnologie, $immagine, $video, $link_github, $id]);
    // Viene restituito un messaggio di successo in JSON
    echo json_encode(["messaggio" => "Progetto modificato con successo!"]);


//------DELETE-------CANCELLA: voglio rimuovere un progetto?-> DELETE riceve l'id del progetto e lo elimina dal database.
} elseif ($metodo == 'DELETE') {
    // Vengono letti i dati JSON in arrivo dal client
    $dati = json_decode(file_get_contents('php://input'), true);
    // Viene estratto l'id del progetto da eliminare
    $id = $dati['id'];
    // Viene preparata ed eseguita la query per eliminare il progetto con l'id specificato
    $stmt = $pdo->prepare("DELETE FROM progetti WHERE id=?");
    $stmt->execute([$id]);
    // Viene restituito un messaggio di successo in JSON
    echo json_encode(["messaggio" => "Progetto eliminato con successo!"]);
}
?>