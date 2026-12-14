<?php
$titrePage = 'Services';
$filieres  = require 'shared/filieres.php';
include 'shared/header.php';

// Autres services offerts aux étudiants
$autresServices = [
    ['titre' => 'Bibliothèque universitaire',       'desc' => 'Ouvrages, supports de cours et espaces de lecture pour étudier au calme.'],
    ['titre' => 'Salle informatique et Internet',   'desc' => 'Postes de travail et accès à Internet pour les recherches et les travaux pratiques.'],
    ['titre' => 'Orientation et suivi académique',  'desc' => 'Conseils pour choisir sa filière et accompagnement tout au long du parcours.'],
    ['titre' => 'Stages et insertion professionnelle', 'desc' => 'Mise en relation avec des entreprises et des institutions pour les stages et l\'emploi.'],
    ['titre' => 'Formation continue',               'desc' => 'Cours du soir et sessions de perfectionnement pour les professionnels.'],
    ['titre' => 'Vie étudiante',                    'desc' => 'Activités culturelles, sportives et associatives pour enrichir la vie sur le campus.'],
];
?>

<section class="page-titre">
    <div class="conteneur">
        <h1>Nos services</h1>
        <p>Des formations variées et un accompagnement complet pour réussir vos études.</p>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <h2>Facultés et filières</h2>
        <p class="intro"><?= count($filieres) ?> filières pour construire votre avenir professionnel.</p>

        <div class="grille">
            <?php foreach ($filieres as $f): ?>
                <article class="carte">
                    <img class="carte-photo" src="<?= $f['photo'] ?>" alt="Étudiants de la filière <?= htmlspecialchars($f['nom']) ?>">
                    <div class="carte-corps">
                        <h3><?= $f['icone'] ?> <?= htmlspecialchars($f['nom']) ?></h3>
                        <p><?= htmlspecialchars($f['desc']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-beige">
    <div class="conteneur">
        <h2>Services aux étudiants</h2>
        <p class="intro">Au-delà des cours, l'UAH met à votre disposition des services pour faciliter votre quotidien.</p>

        <div class="grille grille-3">
            <?php foreach ($autresServices as $s): ?>
                <article class="bloc">
                    <h3><?= htmlspecialchars($s['titre']) ?></h3>
                    <p><?= htmlspecialchars($s['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bandeau">
    <div class="conteneur">
        <h2>Une question sur une filière ?</h2>
        <p>Notre équipe vous renseigne sur les conditions d'admission et les programmes.</p>
        <a class="btn btn-clair" href="contact.php">Nous écrire</a>
    </div>
</section>

<?php include 'shared/footer.php'; ?>
