<?php
$titrePage = 'À propos';
include 'shared/header.php';
?>

<section class="page-titre">
    <div class="conteneur">
        <h1>À propos de l'UAH</h1>
        <p>Notre histoire, notre mission et la vision qui nous guident.</p>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <h2>Historique</h2>
        <div class="deux-col">
            <div>
                <p>L'Université APEX d'Haïti est née en 2023 aux Cayes, d'un constat simple : le Sud du pays a besoin d'un enseignement supérieur de qualité, proche de ses jeunes et adapté à ses réalités. Le mot « APEX », qui désigne le sommet, traduit l'ambition de son fondateur, Laibhen Emmanuel Vendersar : conduire chaque étudiant au plus haut de son potentiel.</p>
                <p>Dès sa création, l'université s'est donné pour règle de lier la rigueur académique à l'utilité sociale. Les premières promotions ont permis de construire une communauté soudée d'enseignants, de personnel administratif et d'étudiants.</p>
                <p>D'année en année, l'offre de formation s'est élargie pour répondre aux besoins du pays : de l'informatique à la médecine, du génie civil aux arts, l'UAH propose aujourd'hui treize facultés et filières.</p>
            </div>
            <figure class="cadre-photo cadre-portrait">
                <img src="<?= $img['fondateur'] ?>" alt="Laibhen Emmanuel Vendersar, fondateur de l'Université APEX d'Haïti">
                <figcaption>Laibhen Emmanuel Vendersar, fondateur de l'UAH.</figcaption>
            </figure>
        </div>

        <ol class="chrono">
            <li><strong>2023</strong><span>Fondation de l'Université APEX d'Haïti aux Cayes et ouverture des premières filières.</span></li>
            <li><strong>Les premières années</strong><span>Structuration des programmes, recrutement du corps enseignant et accueil des premières promotions.</span></li>
            <li><strong>Aujourd'hui</strong><span>Treize facultés et filières, et des diplômés qui s'insèrent dans la vie professionnelle.</span></li>
        </ol>
    </div>
</section>

<section class="section section-beige">
    <div class="conteneur">
        <div class="grille grille-3">
            <article class="bloc">
                <h2>Notre mission</h2>
                <p>Offrir un enseignement supérieur de qualité, accessible et ancré dans les réalités haïtiennes, afin de former des professionnels compétents, éthiques et créatifs. Nous voulons faire de chaque étudiant un acteur du développement durable de sa communauté et du pays.</p>
            </article>
            <article class="bloc">
                <h2>Notre vision</h2>
                <p>Devenir une université de référence en Haïti et dans la Caraïbe, reconnue pour l'excellence de ses programmes, la qualité de sa recherche et l'engagement de ses diplômés au service de la société.</p>
            </article>
            <article class="bloc">
                <h2>Nos valeurs</h2>
                <p>Excellence, intégrité, respect, solidarité et sens des responsabilités. Ces valeurs guident nos décisions et notre relation avec les étudiants, les familles et les partenaires.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <h2>Nos objectifs</h2>
        <ul class="objectifs">
            <li>Garantir une formation académique rigoureuse, à jour et orientée vers l'emploi.</li>
            <li>Développer des compétences pratiques grâce aux stages, aux travaux dirigés et aux projets.</li>
            <li>Faciliter l'accès à l'enseignement supérieur pour les jeunes du Sud et de tout le pays.</li>
            <li>Promouvoir la recherche, l'innovation et l'entrepreneuriat.</li>
            <li>Renforcer les partenariats avec les institutions, les entreprises et les universités étrangères.</li>
            <li>Former des citoyens responsables, attachés aux valeurs d'éthique et de service public.</li>
        </ul>
    </div>
</section>

<?php include 'shared/footer.php'; ?>
