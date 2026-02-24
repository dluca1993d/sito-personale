<?php
// QUESTO FILE (config.php) ESEGUE LA CONNESSIONE PDO TRA PHP E DB. 

// Credenziali di connessione 
$host = "localhost"; // con XAMPP e` sempre localhost
$dbname = "sito_personale_db"; // nome db
$user = "root"; // con XAMPP e` sempre root
$password = "";

// Gestisce gli errori, prova a connettersi e se fallisce cattura l'errore invece di bloccare tutto:
// 1- new PDO() crea una nuova connessione al db e tra parentesi dico che uso MySQL con le credenziali di connessione di sopra
// 2- setAttribute= se ce un errore SQL lancia un'eccezione (senza questo gli errori passerebbero e non si saprebbe cosa ce di storto)
// 3- catch() intercetta l'errore
// 4- die() dice cosa non ha funzionato
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connessione fallita: " . $e->getMessage());
}

?>