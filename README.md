# Portfolio Siala ANOH

Portfolio professionnel moderne développé en PHP pour présenter mon parcours de Business Analyst Data.

## 🚀 Fonctionnalités

- **Design moderne et responsive** : Interface élégante qui s'adapte à tous les écrans
- **Navigation fluide** : Menu dynamique avec smooth scroll
- **Sections complètes** :
  - Présentation personnelle
  - Expériences professionnelles (timeline interactive)
  - Compétences techniques et soft skills
  - Projets réalisés
  - Formation et certifications
  - Formulaire de contact fonctionnel

## 🛠️ Technologies utilisées

- **PHP 7.4+** : Backend et gestion des données
- **HTML5** : Structure sémantique
- **CSS3** : Styles modernes avec animations et gradients
- **JavaScript** : Interactions et animations
- **Font Awesome** : Icônes professionnelles
- **Google Fonts (Poppins)** : Typographie moderne

## 📋 Prérequis

- PHP 7.4 ou supérieur
- Serveur web (Apache, Nginx, ou serveur intégré PHP)
- Configuration pour l'envoi d'emails (pour le formulaire de contact)

## 🔧 Installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd C:\Users\DELL\Downloads\Github\Cv-Eunice
   ```

2. **Démarrer un serveur local**
   
   Option 1 - Serveur PHP intégré :
   ```bash
   php -S localhost:8000
   ```
   
   Option 2 - XAMPP/WAMP/MAMP :
   - Placer le dossier dans `htdocs` ou `www`
   - Accéder via `http://localhost/Cv-Eunice`

3. **Accéder au portfolio**
   - Ouvrir votre navigateur
   - Aller à `http://localhost:8000` (ou votre configuration)

## ⚙️ Configuration

### Formulaire de contact

Pour que le formulaire de contact fonctionne, modifiez dans `contact.php` :

```php
$destinataire = "votre-email@exemple.com";
```

**Note** : Pour un environnement de production, configurez un serveur SMTP ou utilisez un service d'envoi d'emails (SendGrid, Mailgun, etc.).

### Personnalisation

Toutes les données du portfolio sont centralisées dans `index.php` au début du fichier :

```php
$profil = [...];
$experiences = [...];
$competences = [...];
// etc.
```

Modifiez ces tableaux PHP pour personnaliser le contenu.

## 📁 Structure du projet

```
Cv-Eunice/
├── index.php           # Page principale (contient les données)
├── contact.php         # Traitement du formulaire de contact
├── style.css          # Styles CSS
├── script.js          # Interactions JavaScript
├── README.md          # Ce fichier
└── Siala_ANOH__CV.pdf # CV au format PDF
```

## 🎨 Personnalisation des couleurs

Les couleurs sont définies en variables CSS dans `style.css` :

```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #8b5cf6;
    --accent-color: #ec4899;
    /* ... */
}
```

## 📱 Responsive Design

Le portfolio est entièrement responsive avec des breakpoints pour :
- 📱 Mobile : < 480px
- 📱 Tablette : < 968px
- 💻 Desktop : > 968px

## ✨ Animations

Le portfolio inclut plusieurs animations :
- Effet de parallaxe sur le hero
- Animations au scroll (Intersection Observer)
- Effet typing sur le titre
- Compteur animé pour les statistiques
- Hover effects sur les cartes

## 🚀 Déploiement

### Hébergement web classique

1. Uploader tous les fichiers via FTP
2. Configurer les permissions (755 pour les dossiers, 644 pour les fichiers)
3. Vérifier la configuration PHP et l'envoi d'emails

### Serveur avec accès SSH

```bash
git clone [votre-repo]
cd Cv-Eunice
# Configuration de votre serveur web (Apache/Nginx)
```

## 📧 Contact

- **Email** : anohsiala@gmail.com
- **Téléphone** : 0749020152
- **LinkedIn** : [Siala Anoh](https://www.linkedin.com/in/siala-anoh)
- **Localisation** : Massy (91300)

## 📝 Licence

Ce portfolio est un projet personnel. Tous droits réservés © 2025 Siala ANOH

## 🙏 Crédits

- Icons : [Font Awesome](https://fontawesome.com/)
- Fonts : [Google Fonts - Poppins](https://fonts.google.com/)

---

**Développé avec ❤️ par Siala ANOH**
