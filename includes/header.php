<?php

// Array menu
$menu = [
    "index" => "Home",
    "portfolio" => "Portfolio",
    "contatti" => "Contatti"
    ];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <meta name="description" content="Sito personale per portfolio">
    <meta name="keywords" content="portfolio, progetti, developer, web, software">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="stile.css">
</head>

<body class="<?php echo $pagAttiva; ?>">

<!--SEZIONE HEADER-->
<!--Non voglio questo header in Contatti e Portfolio quindi dico:
se la pagAttiva non e` Portfolio e neanche Contatti, mettimi questo header (quindi solo in home) -->
<?php if ($pagAttiva != "contatti" && $pagAttiva != "portfolio"): ?> 
<header>
    <div class="logo">
        <img src="assets/img-logo.png" alt="Logo">
    </div>

    <div class="ecg-container">
        <svg viewBox="0 0 800 200" preserveAspectRatio="none">
            <polyline class="ecg-line" points="0,100 50,100 70,50 100,150 150,100 200,100 250,80 300,120 350,100 400,100 450,60 500,140 550,100 600,100 650,90 700,110 750,100, 800,100 850,60 900,140 950,100 1000,120 1050,100" />
        </svg>
    </div>

    <div class="pc">
        <img src="assets/pc.png" alt="PC">
    </div>


</header>
<?php endif?>

  <!-- SEZIONE MENU -->
    <section>
        <nav class="nav">
            <div class="menu-toggle" id="mobile-menu">
                &#9776; <!-- icona hamburger -->
            </div>
            <ul class="nav-list">
                <?php
                // Ciclo itera ogni voce del menu e illumina quando cliccata
                foreach ($menu as $chiave => $valore) {
                    if ($pagAttiva == $chiave) {
                        $statoLink = "nav-link attiva";
                    } else {
                        $statoLink = "nav-link";
                    }
                    // Stampa Home, Portfolio e Contatti nel menu
                    echo "<li class='nav-item'><a class='$statoLink' href='$chiave.php'>$valore</a></li>";
                }
                ?>
            </ul>
        </nav>
    </section>

