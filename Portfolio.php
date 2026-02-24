<?php
$pagAttiva = "portfolio";
$title = "Portfolio";
include 'includes/header.php';
include 'config.php';

// LEGGE TUTTI I PROGETTI DEL DB

// query() si usa per SELECT semplici senza parametri provenienti dall'utente
$stmt = $pdo->query("SELECT * FROM progetti");
// fetchAll() prende tutti i risultati e li mette in un array PHP
// $progetti sarà un array dove ogni elemento è un progetto con tutti i suoi campi
$progetti = $stmt->fetchAll();


?>



<!--Ciclo i miei progetti (non li introduco uno alla volta) per farli comparire nella pagina-->
<main class="portfolio">
<div class="progetti-grid">
<?php foreach ($progetti as $progetto): ?>
    <div class="progetto">
        <h2><?php echo $progetto['titolo']; ?></h2>
        
        <?php if ($progetto['immagine']): ?>
            <img src="<?php echo $progetto['immagine']; ?>" alt="<?php echo $progetto['titolo']; ?>">
        <?php endif; ?>
        
        <p><?php echo $progetto['descrizione']; ?></p>
        <p><strong>Tecnologie:</strong> <?php echo $progetto['tecnologie']; ?></p>
        
        <?php if ($progetto['video']): ?>
            <video controls>
                <source src="<?php echo $progetto['video']; ?>" type="video/mp4">
            </video>
        <?php endif; ?>
        
        <?php if ($progetto['link_github']): ?>
            <a href="<?php echo $progetto['link_github']; ?>" target="_blank">Vedi su GitHub</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>
</main>

<?php include 'includes/footer.php'; ?>