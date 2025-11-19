<?php
// views/utilisateurs/connexion.php
// session_start();
require "database/database.php";

// === TRAITEMENT DU FORMULAIRE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if (empty($login) || empty($mdp)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ? AND mdp = ? AND etat = 'Actif'");
            $stmt->execute([$login, $mdp]);
            $user = $stmt->fetch();

            if ($user) {
                $_SESSION['utilisateur_id'] = $user['utilisateur_id'];
                $_SESSION['nom_prenom'] = $user['nom_prenom'];
                $_SESSION['login'] = $user['login'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['photo'] = $user['photo'];
                $_SESSION['type_photo'] = $user['type_photo'];

                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
                $redirect = $base . '/utilisateur/dashboard';
                echo "<script>window.location.replace('$redirect');</script>";
                exit;
            } else {
                $error = "Login ou mot de passe incorrect.";
            }
        } catch (Exception $e) {
            $error = "Erreur système. Réessayez plus tard.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutra+ | Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --dark: #1e293b;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            overflow: hidden;
        }

        /* === CARTE COMPACTE & CENTRÉE === */
        .login-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 360px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);
        }

        /* === LOGO === */
        .logo {
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            font-size: 1.6rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        .title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.4rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 1.8rem;
        }

        /* === FORMULAIRE === */
        .form-group {
            margin-bottom: 1.2rem;
            text-align: left;
        }

        .form-label {
            font-weight: 500;
            color: var(--dark);
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 0 1rem 0 2.8rem;
            border: 2px solid #e2e8f0;
            border-radius: 1rem;
            font-size: 0.95rem;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
        }

        /* === BOUTON === */
        .btn-login {
            width: 100%;
            height: 48px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 1rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.8rem;
        }

        .btn-login:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* === ERREUR === */
        .alert {
            background: #fee2e2;
            color: var(--danger);
            border: 1px solid #fecaca;
            border-radius: 1rem;
            padding: 0.9rem;
            margin-bottom: 1.2rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* === LIENS === */
        .links {
            margin-top: 1.2rem;
            font-size: 0.85rem;
        }

        .links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .divider {
            color: #94a3b8;
            margin: 0 0.5rem;
        }

        /* === FOOTER === */
        .footer {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* === RESPONSIVE === */
        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
                max-width: 320px;
                margin: 1rem;
            }
            .title {
                font-size: 1.5rem;
            }
            .logo {
                width: 55px;
                height: 55px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="login-card">
    <!-- LOGO -->
    <div class="logo">
        <i class="fas fa-hotel"></i>
    </div>
    <h1 class="title">Soutra+</h1>
    <p class="subtitle">Connexion sécurisée</p>

    <!-- ERREUR -->
    <?php if (isset($error)): ?>
        <div class="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE -->
    <form method="post" action="">
        <div class="form-group">
            <label class="form-label">Identifiant</label>
            <div class="input-wrapper">
                <input type="text" name="login" class="form-control" placeholder="votre.login" required autofocus>
                <i class="fas fa-user input-icon"></i>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Mot de passe</label>
            <div class="input-wrapper">
                <input type="password" name="mdp" class="form-control" placeholder="••••••••" required>
                <i class="fas fa-lock input-icon"></i>
            </div>
        </div>

        <button type="submit" class="btn-login">
            Se connecter
        </button>
    </form>

    <div class="links">
        <a href="../inscription.php">Créer un compte</a>
        <span class="divider">•</span>
        <a href="#">Mot de passe oublié ?</a>
    </div>

    <div class="footer">
        © 2025 <a href="#">Soutra+</a> • Côte d'Ivoire
    </div>
</div>

<script>
    // Animation douce au focus
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', () => {
            input.style.transform = 'scale(1.02)';
        });
        input.addEventListener('blur', () => {
            input.style.transform = 'scale(1)';
        });
    });
</script>
</body>
</html>