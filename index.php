<?php 

// VARIABILI
$title = "Portfolio-Dante Luca Dimitri";
$pagAttiva = "home";
$icone = [
    "Flutter", "dart", "unity", "html5",
    "css3", "php", "mysql", "mariadb",
    "wordpress", "laravel", "dreamweaver", "github",
];

//Collegamento di header ad index
include 'includes/header.php'; 

?>

    <!-- Cicla le icone una alla volta -->
    <div class="tech-icons">
        <?php foreach($icone as $icona): ?>
            <img src="assets/tech/<?php echo $icona ?>-original.svg" alt="<?php echo $icona ?>">
        <?php endforeach; ?>
    </div>

    <main>
        <h1 class="title-body-index">Benvenuti nel mio sito portfolio!</h1>
        <h2 class="subtitle-body-index">About me</h2>
        <p class="par-body-index">
            Sono Dante Luca Dimitri, o semplicemente Luca, sono uno sviluppatore junior in continua formazione, con forte interesse per lo sviluppo software, mobile e web. Sto costruendo il mio percorso attraverso studio autonomo, corsi strutturati e progetti pratici. Ho approfondito Flutter/Dart, realizzando applicazioni mobile e integrando Realtà Aumentata con ARCore. Parallelamente sto consolidando competenze nello sviluppo web frequentando un corso che mi ha permesso di lavorare con HTML, CSS, WordPress, PHP, MySQL e Laravel. In autonomia sto inoltre studiando C# e Unity, affiancando la teoria a progetti concreti.
        </p>
    </main>

<!-- Collegamento di footer a index -->
<?php include 'includes/footer.php'; ?>



