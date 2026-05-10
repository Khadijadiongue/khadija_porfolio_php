<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets | Khadidiatou Diongue</title>
    <link rel="stylesheet" href="../Css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<?php 
$resultats = [
    [
        'titre' => 'Systèmes Embarqués (RFID)',
        'description' => 'Conception d\'un système de lecture de badges avec le module MFRC522.',
        'image' => '../image/arduino projet.jpeg',
        'technologies' => ['Arduino', 'MFRC522']
    ],
    [
        'titre' => 'Web Design & CSS',
        'description' => 'Réalisation d\'interfaces web modernes et adaptatives (Responsive Design).',
        'image' => '../image/css.jpeg',
        'technologies' => ['CSS', 'HTML']
    ],
    [
        'titre' => 'Interactivité JavaScript',
        'description' => 'Développement de fonctionnalités dynamiques côté client.',
        'image' => '../image/javascript projet.pdf.jpeg',
        'technologies' => ['JavaScript', 'HTML', 'CSS']
    ],
    [
        'titre' => 'Administration Réseau',
        'description' => 'Configuration de services réseaux (DNS, DHCP, Active Directory) sur Windows Server.',
        'image' => '../image/réseau.png',
        'technologies' => ['Windows Server', 'Cisco Packet Tracer', 'DNS']
    ],
    [
        'titre' => 'Optimisation & MySQL',
        'description' => 'Gestion de données et résolution de problèmes d\'optimisation linéaire.',
        'image' => '../image/algo.png',
        'technologies' => ['MySQL', 'Algorithme']
    ],
    [
        'titre' => 'Structure Web HTML',
        'description' => 'Maîtrise de la sémantique HTML5 pour un référencement et une structure propres.',
        'image' => '../image/html.jpeg',
        'technologies' => ['HTML']
    ]
];

$search = $_GET['search'] ?? '';
$projets__afficher = [];
foreach ($resultats as $projet) {
    if (empty($search) || stripos($projet['titre'], $search) !== false || stripos($projet['description'], $search) !== false) {
        $projets__afficher[] = $projet;
    }
}
?>

<header>
    <?php $titre_page="Mes Projets"; ?>
    <?php require '../Composants/navigation.php'; ?>
</header>

<main class="projects-page">
    <div class="projects-header">
        <span class="hero-tag">Portfolio</span>
        <h2 class="section-title">Mes <span class="highlight">Réalisations</span></h2>
        
        <form class="search-container" method="GET" action="">
            <input type="text" placeholder="Rechercher un projet (ex: MySQL, Arduino...)" name="search" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Rechercher</button>
        </form>
    </div>

    <section class="projects-grid">
        <?php foreach ($projets__afficher as $projet) : ?>
            <div class="project-card">
                <div class="project-image">
                    <img src="<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                </div>
                <div class="project-info">
                    <h3><?= htmlspecialchars($projet['titre']) ?></h3>
                    <p><?= htmlspecialchars($projet['description']) ?></p>
                    
                    <div class="technologies">
                        <?php foreach ($projet['technologies'] as $t) : ?>
                            <span class="badge"><?= htmlspecialchars($t) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <a href="<?= htmlspecialchars($projet['image']) ?>" class="btn-detail">Voir le projet</a>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($projets__afficher)) : ?>
            <div class="no-result">
                <p>Aucun projet ne correspond à votre recherche "<strong><?= htmlspecialchars($search) ?></strong>".</p>
                <a href="projet.php" class="btn">Afficher tous les projets</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require '../Composants/pied-de-page.php'; ?>

</body>
</html>