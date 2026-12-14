<?php
$titrePage = 'Accueil';
$filieres  = require 'shared/filieres.php';
include 'shared/header.php';
?>

<section class="hero" style="background-image: url('<?= $img['campus'] ?>');">
    <div class="conteneur">
        <div class="hero-contenu">
            <img class="hero-logo" src="<?= $img['logo'] ?>" alt="Logo de l'Université APEX d'Haïti">
            <h1>Université APEX d'Haïti</h1>
            <p class="hero-texte">Au cœur des Cayes, nous formons les cadres qui construiront le Sud et Haïti de demain.</p>
            <div class="hero-actions">
                <a class="btn" href="services.php">Découvrir nos facultés</a>
                <a class="btn btn-clair" href="contact.php">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur deux-col">
        <div>
            <h2>Une université ancrée dans le Sud</h2>
            <p>Fondée en 2023 aux Cayes, l'Université APEX d'Haïti (UAH) offre un enseignement supérieur exigeant, accessible et tourné vers les besoins réels du pays.</p>
            <p>Nos <?= count($filieres) ?> facultés et filières couvrent la santé, l'ingénierie, le droit, la gestion, l'éducation, l'agronomie, les sciences humaines et les arts. Chaque étudiant y trouve un cadre sérieux pour apprendre, s'épanouir et s'insérer dans la vie active.</p>
            <a class="btn btn-sombre" href="about.php">Lire notre histoire</a>
        </div>
        <figure class="cadre-photo">
            <img src="<?= $img['graduation'] ?>" alt="Cérémonie de remise des diplômes de l'UAH">
            <figcaption>Nos diplômés, la fierté de l'UAH.</figcaption>
        </figure>
    </div>
</section>

<section class="section section-beige">
    <div class="conteneur">
        <h2>Nos activités</h2>
        <p class="intro">Nos <?= count($filieres) ?> facultés et filières, pour construire votre avenir professionnel.</p>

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

        <p class="centre"><a class="btn btn-sombre" href="services.php">Voir les services de l'UAH</a></p>
    </div>
</section>

<section class="bandeau">
    <div class="conteneur">
        <h2>Prêt à rejoindre la prochaine promotion ?</h2>
        <p>Écrivez-nous : nous répondons à vos questions sur l'admission et les programmes.</p>
        <a class="btn btn-clair" href="contact.php">Demander des informations</a>
    </div>
</section>

<?php include 'shared/footer.php'; ?>
