<?php
$footerContent = [
    "copy" => "© 2026 Dante Luca Dimitri. Tutti i diritti riservati.",
    "email" => [
        "label" => "lucadimitri.dev@gmail.com",
        "href"  => "mailto:lucadimitri.dev@gmail.com",
        "target" => ""
    ]
];

$social = [
    [
        "label"  => "https://github.com/dluca1993d",
        "href"   => "https://github.com/dluca1993d",
        "target" => "_blank"
    ],
    [
        "label"  => "www.linkedin.com/in/dantelucadimitri",
        "href"   => "https://linkedin.com/in/dantelucadimitri",
        "target" => "_blank"
    ]
];
?>

<footer>
    <div class="footer-content">
        <p><?php echo $footerContent["copy"] ?></p>
        <p>💻<a href="<?php echo $footerContent["email"]["href"] ?>"><?php echo $footerContent["email"]["label"] ?></a></p>
        <div class="social">
            <?php foreach ($social as $link): ?>
                <p>🔗<a href="<?php echo $link["href"] ?>" target="<?php echo $link["target"] ?>"><?php echo $link["label"] ?></a></p>
            <?php endforeach; ?>
        </div>
    </div>
</footer>

<!-- collegamento a JS esterno -->
<script src="JS/menu.js"></script>

</body>
</html>