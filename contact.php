<?php
// Configuration
$destinataire = "anohsiala@gmail.com";
$sujet_prefix = "[Portfolio Contact] ";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupérer et nettoyer les données
    $nom = isset($_POST['nom']) ? htmlspecialchars(trim($_POST['nom'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $sujet = isset($_POST['sujet']) ? htmlspecialchars(trim($_POST['sujet'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
    
    // Validation des données
    $erreurs = [];
    
    if (empty($nom)) {
        $erreurs[] = "Le nom est requis.";
    }
    
    if (empty($email)) {
        $erreurs[] = "L'email est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    
    if (empty($sujet)) {
        $erreurs[] = "Le sujet est requis.";
    }
    
    if (empty($message)) {
        $erreurs[] = "Le message est requis.";
    }
    
    // Si pas d'erreurs, envoyer l'email
    if (empty($erreurs)) {
        
        // Préparer le contenu de l'email
        $sujet_email = $sujet_prefix . $sujet;
        
        $contenu_email = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #6366f1, #ec4899); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .info-row { margin: 15px 0; padding: 10px; background: white; border-radius: 5px; }
                .label { font-weight: bold; color: #6366f1; }
                .footer { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Nouveau message depuis votre portfolio</h2>
                </div>
                <div class='content'>
                    <div class='info-row'>
                        <span class='label'>Nom :</span> {$nom}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Email :</span> {$email}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Sujet :</span> {$sujet}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Message :</span><br><br>
                        " . nl2br($message) . "
                    </div>
                    <div class='footer'>
                        <p>Ce message a été envoyé depuis votre portfolio le " . date('d/m/Y à H:i') . "</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // En-têtes de l'email
        $headers = [
            'From' => $email,
            'Reply-To' => $email,
            'X-Mailer' => 'PHP/' . phpversion(),
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8'
        ];
        
        $headers_string = '';
        foreach ($headers as $key => $value) {
            $headers_string .= $key . ': ' . $value . "\r\n";
        }
        
        // Envoyer l'email
        if (mail($destinataire, $sujet_email, $contenu_email, $headers_string)) {
            // Succès
            $success = true;
            $message_retour = "Votre message a été envoyé avec succès ! Je vous répondrai dans les plus brefs délais.";
        } else {
            // Échec de l'envoi
            $success = false;
            $message_retour = "Une erreur est survenue lors de l'envoi du message. Veuillez réessayer plus tard ou me contacter directement par email.";
        }
        
    } else {
        // Il y a des erreurs
        $success = false;
        $message_retour = "Erreurs détectées :<br>" . implode("<br>", $erreurs);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Siala ANOH</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .message-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .message-box {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
        }
        
        .error-icon {
            font-size: 4rem;
            color: #ef4444;
            margin-bottom: 1rem;
        }
        
        .message-box h2 {
            margin-bottom: 1rem;
            color: #1e293b;
        }
        
        .message-box p {
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .btn-retour {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-retour:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }
        
        .error-list {
            text-align: left;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="message-container">
        <div class="message-box">
            <?php if (isset($success)): ?>
                <?php if ($success): ?>
                    <div class="success-icon">✓</div>
                    <h2>Message envoyé !</h2>
                <?php else: ?>
                    <div class="error-icon">✗</div>
                    <h2>Erreur</h2>
                <?php endif; ?>
                
                <p><?php echo $message_retour; ?></p>
                
                <a href="index.php" class="btn-retour">Retour au portfolio</a>
            <?php else: ?>
                <h2>Accès direct non autorisé</h2>
                <p>Veuillez utiliser le formulaire de contact.</p>
                <a href="index.php#contact" class="btn-retour">Aller au formulaire</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
