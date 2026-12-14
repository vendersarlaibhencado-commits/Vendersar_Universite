<?php
// ------------------------------------------------------------
// header.php : en-tête et menu de navigation (inclus dans toutes les pages)
// ------------------------------------------------------------

// Nom du fichier de la page actuelle (ex : "about.php").
// Une page peut le remplacer en définissant $pageActive avant l'include.
$pageCourante = $pageActive ?? basename($_SERVER['PHP_SELF']);

// Titre de l'onglet (chaque page peut définir $titrePage)
$titrePage = $titrePage ?? 'Accueil';

// Images du site : pour changer une image, modifier seulement ici
$img = [
    'logo'       => 'public/img/logo.svg',
    'campus'     => 'public/img/campus.svg',
    'graduation' => 'public/img/graduation.svg',
    'fondateur'  => 'public/img/fondateur.jpg',
];

// Liens du menu : fichier => texte affiché
$menu = [
    'index.php'    => 'Accueil',
    'about.php'    => 'À propos',
    'services.php' => 'Services',
    'contact.php'  => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage) ?> | Université APEX d'Haïti</title>
    <link rel="icon" href="<?= $img['logo'] ?>" type="image/svg+xml">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<header class="entete">
    <div class="conteneur entete-interne">
        <a class="marque" href="index.php">
            <img src="<?= $img['logo'] ?>" alt="Logo de l'UAH">
            <span>Université APEX d'Haïti
                <small>Les Cayes · Haïti</small>
            </span>
        </a>

        <button class="burger" id="burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false">☰</button>

        <nav aria-label="Navigation principale">
            <ul class="menu" id="menu">
                <?php foreach ($menu as $fichier => $texte): ?>
                    <li>
                        <a href="<?= $fichier ?>" class="<?= ($pageCourante === $fichier) ? 'actif' : '' ?>"><?= $texte ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>

<main>
