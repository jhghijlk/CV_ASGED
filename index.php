<?php
// Données du portfolio
$profil = [
    'nom' => 'Siala ANOH',
    'titre' => 'Business Analyst GED',
    'description' => "Business Analyst Data avec expérience confirmée en analyse et exploitation de données opérationnelles pour le pilotage de la performance et de la qualité de service. Expertise en conception de tableaux de bord décisionnels (Power BI, Excel avancé), analyse de données métiers et contractuelles, et identification d'axes d'amélioration des processus.",
    'email' => 'anohsiala@gmail.com',
    'telephone' => '0749020152',
    'linkedin' => 'Siala Anoh',
    'adresse' => 'Massy (91300)',
    'mobilite' => 'Toute la France'
];

$experiences = [
    [
        'poste' => 'Stagiaire analyste qualité des données du système de gestion des habilitations métiers',
        'entreprise' => 'ORANGE SA',
        'lieu' => 'Paris, France',
        'periode' => 'Mars 2025 – Septembre 2025',
        'missions' => [
            'Recueil des besoins auprès des équipes métiers et modélisation de données et formalisation des attentes.',
            'Analyse de la qualité et conformité des données dans PostgreSQL ; correction des anomalies et écarts (forte réduction des erreurs).',
            'Rédaction de documents fonctionnels, revues métiers et applicatives.',
            'Coordination entre MOA, MOE, équipes métiers et développeurs.',
            'Définition et suivi d\'indicateurs KPI pour sécuriser les processus data.',
            'Rédaction et suivi des cahiers de recette applicative.',
            'Participation à la migration d\'un outil de référentiel (56% de rôles construits).',
            'Audit complet de 206 tables pour analyser la conformité et la cohérence des données.'
        ]
    ],
    [
        'poste' => 'Consultante Data',
        'entreprise' => 'MAZARS',
        'lieu' => 'Paris, France',
        'periode' => 'Octobre 2024 - Février 2025',
        'missions' => [
            'Migration de scripts SAS vers R.',
            'Étude et benchmark d\'outils IA pour l\'automatisation des développements.',
            'Conception de maquettes et scénarios de tests.',
            'Production d\'analyses et recommandations stratégiques.'
        ]
    ],
    [
        'poste' => 'Équipière Polyvalente',
        'entreprise' => 'QUICK',
        'lieu' => 'Châtenay, France',
        'periode' => 'Septembre 2023 - Octobre 2024',
        'missions' => [
            'Optimisation de la gestion des stocks : réduction des ruptures de 20% via amélioration du processus de réapprovisionnement',
            'Excellence service client : augmentation de la satisfaction client de 15% (mesure NPS) grâce à un service personnalisé',
            'Gestion de caisse : traitement de 150+ transactions/jour avec un taux d\'erreur <0,5%'
        ]
    ]
];

$competences = [
    'Outils décisionnels' => ['PowerBI', 'SQL', 'Python', 'R', 'Excel', 'Dataiku', 'Access', 'Power Query', 'VBA'],
    'Gestion de projets' => ['Conduite de projets', 'Coordination d\'équipes', 'Conformité réglementaire', 'Analyse et gestion de la data', 'Agile', 'Jira', 'Gantt'],
    'Qualité' => ['Rigueur', 'Autonomie', 'Adaptabilité', 'Travail en équipe', 'Esprit analytique', 'Esprit de synthèse', 'Communication']
];

$projets = [
    [
        'nom' => 'Power BI – Ville de Paris',
        'description' => 'Analyse des anomalies de l\'application Dans ma Rue et création de dashboards pour optimiser leur traitement.',
        'technologies' => ['Power BI', 'Excel']
    ],
    [
        'nom' => 'NLP en Python – Analyse des sentiments Twitter',
        'description' => 'Classification avec modèles ML pour analyser les sentiments sur Twitter.',
        'technologies' => ['Python', 'NLP', 'Machine Learning']
    ],
    [
        'nom' => 'R – Analyses statistiques et économétriques',
        'description' => 'Modélisation des facteurs de survie (Titanic), Analyse du lien âge–tabagisme, Estimation des rendements de portefeuilles (MEDAF).',
        'technologies' => ['R', 'Statistiques', 'Économétrie']
    ]
];

$formations = [
    [
        'diplome' => 'Master Big Data Analyse et Business Intelligence',
        'etablissement' => 'Université Sorbonne Paris Nord',
        'periode' => '2023-2025',
        'details' => 'Économétrie appliquée sous R, AI for Business Analytics, Machine Learning, Deep Learning, LLM, Prompt engineering, NLP, Data Quality, Data Governance, Power BI, SQL, Python, Méthodologies Agile'
    ],
    [
        'diplome' => 'Licence Finance Économie Internationale',
        'etablissement' => 'Université de Versailles Saint-Quentin',
        'periode' => '2021 - 2023',
        'details' => 'Statistiques descriptives et inférentielles, Probabilités, Économie internationale, Finance de marché, Analyse financière, Économétrie'
    ]
];

$certifications = [
    'DATAIKU Core Designer Certificate',
    'DATAIKU ML Practitioner'
];

$langues = [
    'Français' => 'Native',
    'Anglais' => 'Courant'
];

$interets = ['Beauté et bien-être', 'Dessins', 'Voyage', 'Guitare'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $profil['nom']; ?> - Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand"><?php echo $profil['nom']; ?></div>
            <ul class="nav-menu">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#a-propos">À propos</a></li>
                <li><a href="#experiences">Expériences</a></li>
                <li><a href="#competences">Compétences</a></li>
                <li><a href="#projets">Projets</a></li>
                <li><a href="#formation">Formation</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
    <section id="accueil" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    Bonjour, je suis <span class="highlight"><?php echo $profil['nom']; ?></span>
                </h1>
                <h2 class="hero-subtitle"><?php echo $profil['titre']; ?></h2>
                <p class="hero-description"><?php echo $profil['description']; ?></p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">Me contacter</a>
                    <a href="#projets" class="btn btn-secondary">Voir mes projets</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="profile-circle">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Section À propos -->
    <section id="a-propos" class="section">
        <div class="container">
            <h2 class="section-title">À propos de moi</h2>
            <div class="about-content">
                <div class="about-text">
                    <p><?php echo $profil['description']; ?></p>
                    <div class="about-info">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo $profil['adresse']; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-car"></i>
                            <span>Mobilité : <?php echo $profil['mobilite']; ?></span>
                        </div>
                    </div>
                </div>
                <div class="about-stats">
                    <div class="stat-card">
                        <h3>3+</h3>
                        <p>Années d'expérience</p>
                    </div>
                    <div class="stat-card">
                        <h3>10+</h3>
                        <p>Projets réalisés</p>
                    </div>
                    <div class="stat-card">
                        <h3>2</h3>
                        <p>Certifications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Expériences -->
    <section id="experiences" class="section section-alt">
        <div class="container">
            <h2 class="section-title">Expériences Professionnelles</h2>
            <div class="timeline">
                <?php foreach ($experiences as $index => $exp): ?>
                <div class="timeline-item <?php echo $index % 2 == 0 ? 'left' : 'right'; ?>">
                    <div class="timeline-content">
                        <div class="timeline-date"><?php echo $exp['periode']; ?></div>
                        <h3><?php echo $exp['poste']; ?></h3>
                        <h4><?php echo $exp['entreprise']; ?> - <?php echo $exp['lieu']; ?></h4>
                        <ul class="missions-list">
                            <?php foreach ($exp['missions'] as $mission): ?>
                            <li><?php echo $mission; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section Compétences -->
    <section id="competences" class="section">
        <div class="container">
            <h2 class="section-title">Compétences</h2>
            <div class="skills-container">
                <?php foreach ($competences as $categorie => $skills): ?>
                <div class="skill-category">
                    <h3><?php echo $categorie; ?></h3>
                    <div class="skills-grid">
                        <?php foreach ($skills as $skill): ?>
                        <div class="skill-tag">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $skill; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section Projets -->
    <section id="projets" class="section section-alt">
        <div class="container">
            <h2 class="section-title">Projets Réalisés</h2>
            <div class="projects-grid">
                <?php foreach ($projets as $projet): ?>
                <div class="project-card">
                    <div class="project-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3><?php echo $projet['nom']; ?></h3>
                    <p><?php echo $projet['description']; ?></p>
                    <div class="project-tags">
                        <?php foreach ($projet['technologies'] as $tech): ?>
                        <span class="tag"><?php echo $tech; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section Formation -->
    <section id="formation" class="section">
        <div class="container">
            <h2 class="section-title">Formation & Certifications</h2>
            <div class="education-container">
                <div class="education-section">
                    <h3 class="subsection-title">Diplômes</h3>
                    <?php foreach ($formations as $formation): ?>
                    <div class="education-card">
                        <div class="education-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="education-content">
                            <h4><?php echo $formation['diplome']; ?></h4>
                            <p class="education-school"><?php echo $formation['etablissement']; ?></p>
                            <p class="education-period"><?php echo $formation['periode']; ?></p>
                            <p class="education-details"><?php echo $formation['details']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="certifications-section">
                    <h3 class="subsection-title">Certifications 2025</h3>
                    <div class="certifications-list">
                        <?php foreach ($certifications as $cert): ?>
                        <div class="cert-badge">
                            <i class="fas fa-certificate"></i>
                            <span><?php echo $cert; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <h3 class="subsection-title mt-4">Langues</h3>
                    <div class="langues-list">
                        <?php foreach ($langues as $langue => $niveau): ?>
                        <div class="langue-item">
                            <strong><?php echo $langue; ?>:</strong> <?php echo $niveau; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <h3 class="subsection-title mt-4">Centres d'intérêt</h3>
                    <div class="interets-list">
                        <?php foreach ($interets as $interet): ?>
                        <span class="interet-tag"><?php echo $interet; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section id="contact" class="section section-alt">
        <div class="container">
            <h2 class="section-title">Me contacter</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-card">
                        <i class="fas fa-envelope"></i>
                        <h4>Email</h4>
                        <a href="mailto:<?php echo $profil['email']; ?>"><?php echo $profil['email']; ?></a>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-phone"></i>
                        <h4>Téléphone</h4>
                        <a href="tel:<?php echo $profil['telephone']; ?>"><?php echo $profil['telephone']; ?></a>
                    </div>
                    <div class="contact-card">
                        <i class="fab fa-linkedin"></i>
                        <h4>LinkedIn</h4>
                        <a href="https://www.linkedin.com/in/<?php echo strtolower(str_replace(' ', '-', $profil['linkedin'])); ?>" target="_blank"><?php echo $profil['linkedin']; ?></a>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Envoyez-moi un message</h3>
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <input type="text" name="nom" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Votre email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="sujet" placeholder="Sujet" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" rows="5" placeholder="Votre message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $profil['nom']; ?>. Tous droits réservés.</p>
            <div class="social-links">
                <a href="mailto:<?php echo $profil['email']; ?>"><i class="fas fa-envelope"></i></a>
                <a href="https://www.linkedin.com/in/<?php echo strtolower(str_replace(' ', '-', $profil['linkedin'])); ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
