<?php
$pagAttiva = "contatti";
$title = "Contatti";
include 'includes/header.php';

// MESSAGGIO INVIATO CON SUCCESSO
// isset() controlla che il parametro esista nell'URL prima di leggerlo
// $_GET legge i parametri dall'URL in questo caso successo=1
if (isset($_GET["successo"]) && $_GET["successo"] == 1) {
    echo "<p class='successo'>Messaggio inviato con successo!</p>";;
}
?>

<h1 class="titolo">Contattami per propormi una posizione lavorativa</h1>

<main>
    <form action="salva_contatto.php" method="post"> <!--post e non get per nascondere dati sulla barra URL-->

        <!--1-<label>: il testo descrittivo che l'utente vede
            2-<input>: la casella dove l'utente scrive
            3-for e id devono essere collegati dallo stesso valore
            4- required: nel form si deve obbligatoriamente digitare
            5-il valore di name va introdotto nel code SQL per creare la tabella del DB-->
        <!--Nome-->
        <label for="nome">Nome<span class="obbligatorio">*</label>
        <input type="text" id="nome" name="nome" required>
        <!--Cognome-->
        <label for="cognome">Cognome<span class="obbligatorio">*</label>
        <input type="text" id="cognome" name="cognome" required>
        <!--Nome azienda-->
        <label for="nome_azienda">Nome Azienda</label>
        <input type="text" id="nome_azienda" name="nome_azienda">
        <!--Email-->
        <label for="email">Email<span class="obbligatorio">*</label>
        <input type="email" id="email" name="email" required>
        <!--Telefono-->
        <label for="telefono">Telefono<span class="obbligatorio">*</label>
        <input type="tel" id="telefono" name="telefono" required>
        <!--Messaggio-->
        <label for="messaggio">Messaggio<span class="obbligatorio">*</label>
        <textarea id="messaggio" name="messaggio"></textarea required>
        <!--bottone invia-->
        <button class="btn_text" type="submit">INVIA</button>
    </form>
</main>


<?php include 'includes/footer.php'; ?>

</html>