<?php
// views/utilisateurs/inscription.php
// session_start();
require "database/database.php";

$message = '';
$alert_type = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['utilisateur_id']);
    $nom = trim($_POST['nom_prenom']);
    $login = trim($_POST['login']);
    $mdp = $_POST['mdp'];
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $role = 'Superviseur';
    $etat = 'Actif';

    $photo = null;
    $type_photo = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['photo']['type'], $allowed) && $_FILES['photo']['size'] <= 2 * 1024 * 1024) {
            $photo = file_get_contents($_FILES['photo']['tmp_name']);
            $type_photo = $_FILES['photo']['type'];
        } else {
            $message = "Photo invalide (format ou taille > 2 Mo).";
        }
    }

    if (empty($message)) {
        try {
            $check = $pdo->prepare("SELECT utilisateur_id FROM utilisateurs WHERE login = ?");
            $check->execute([$login]);
            if ($check->fetch()) {
                $message = "Ce login existe déjà.";
            } else {
                $hash = password_hash($mdp, PASSWORD_BCRYPT);
                $sql = "INSERT INTO utilisateurs 
                        (utilisateur_id, nom_prenom, login, mdp, telephone, email, role, photo, type_photo, etat)
                        VALUES (?,?,?,?,?,?,?,?,?,?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id, $nom, $login, $hash, $telephone, $email, $role, $photo, $type_photo, $etat]);
                $message = "Inscription réussie ! Redirection...";
                $alert_type = 'success';
                echo "<script>setTimeout(() => { window.location.href = 'connexion.php'; }, 2000);</script>";
            }
        } catch (Exception $e) {
            $message = "Erreur système.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutra+ | Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --dark: #1e293b;
            --success: #10b981;
            --danger: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body, html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* === CARTE COMPACTE === */
        .register-box {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 380px;
            overflow: hidden;
            position: relative;
        }

        .slider-container {
            position: relative;
            height: 100%;
        }

        .slide {
            padding: 2rem 1.8rem;
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .slide.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* === EN-TÊTE === */
        .header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: white;
            border-radius28: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.6rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        .title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }

        .step {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 0.3rem;
        }

        /* === PROGRESS BAR === */
        .progress-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 1.5rem;
        }

        .progress-dot {
            width: 10px;
            height: 10px;
            background: #cbd5e1;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .progress-dot.active {
            background: var(--primary);
            transform: scale(1.3);
        }

        /* === CHAMPS === */
        .form-group {
            margin-bottom: 1rem;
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
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
        }

        /* === PHOTO SLIDE === */
        .photo-preview {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0.8rem auto;
            border: 3px solid #e2e8f0;
            display: none;
        }

        /* === BOUTONS === */
        .btn {
            height: 48px;
            border: none;
            border-radius: 1rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-next {
            background: var(--primary);
            color: white;
        }

        .btn-next:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .btn-prev {
            background: #e2e8f0;
            color: var(--dark);
            margin-right: 0.5rem;
        }

        .btn-prev:hover {
            background: #cbd5e1;
        }

        .btn-register {
            background: var(--success);
            color: white;
        }

        .btn-register:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        /* === MESSAGE === */
        .alert {
            font-size: 0.85rem;
            padding: 0.8rem;
            border-radius: 1rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .alert-success { background: #dcfce7; color: var(--success); border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: var(--danger); border: 1px solid #fecaca; }

        /* === NAVIGATION === */
        .nav-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        /* === FOOTER === */
        .footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
        }

        /* === RESPONSIVE === */
        @media (max-width: 480px) {
            .register-box {
                max-width: 340px;
                padding: 1.5rem;
            }
            .title { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

<div class="register-box">
    <div class="slider-container">
        <!-- SLIDE 1 -->
        <div class="slide active" id="slide1">
            <div class="header">
                <div class="logo"><i class="fas fa-user-plus"></i></div>
                <div class="title">Inscription</div>
                <div class="step">Étape 1 sur 3</div>
            </div>

            <div class="progress-container">
                <div class="progress-dot active"></div>
                <div class="progress-dot"></div>
                <div class="progress-dot"></div>
            </div>

            <?php if ($message && !$alert_type === 'success'): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form id="form1">
                <div class="form-group">
                    <label class="form-label">ID Utilisateur</label>
                    <div class="input-wrapper">
                        <input type="text" name="utilisateur_id" class="form-control" placeholder="SUP001" required>
                        <i class="fas fa-id-card input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <div class="input-wrapper">
                        <input type="text" name="nom_prenom" class="form-control" placeholder="Jean Dupont" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button type="button" class="btn btn-next" onclick="nextSlide(2)">Suivant <i class="fas fa-arrow-right ms-1"></i></button>
                </div>
            </form>
        </div>

        <!-- SLIDE 2 -->
        <div class="slide" id="slide2">
            <div class="header">
                <div class="title">Identifiants</div>
                <div class="step">Étape 2 sur 3</div>
            </div>

            <div class="progress-container">
                <div class="progress-dot"></div>
                <div class="progress-dot active"></div>
                <div class="progress-dot"></div>
            </div>

            <form id="form2">
                <div class="form-group">
                    <label class="form-label">Login</label>
                    <div class="input-wrapper">
                        <input type="text" name="login" class="form-control" placeholder="jeandupont" required>
                        <i class="fas fa-user-tag input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <div class="input-wrapper">
                        <input type="password" name="mdp" class="form-control" placeholder="6+ caractères" minlength="6" required>
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button type="button" class="btn btn-prev" onclick="prevSlide(1)"><i class="fas fa-arrow-left me-1"></i> Retour</button>
                    <button type="button" class="btn btn-next" onclick="nextSlide(3)">Suivant <i class="fas fa-arrow-right ms-1"></i></button>
                </div>
            </form>
        </div>

        <!-- SLIDE 3 -->
        <div class="slide" id="slide3">
            <div class="header">
                <div class="title">Finaliser</div>
                <div class="step">Étape 3 sur 3</div>
            </div>

            <div class="progress-container">
                <div class="progress-dot"></div>
                <div class="progress-dot"></div>
                <div class="progress-dot active"></div>
            </div>

            <form method="post" enctype="multipart/form-data" id="finalForm">
                <input type="hidden" name="utilisateur_id" id="final_id">
                <input type="hidden" name="nom_prenom" id="final_nom">
                <input type="hidden" name="login" id="final_login">
                <input type="hidden" name="mdp" id="final_mdp">

                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <div class="input-wrapper">
                        <input type="tel" name="telephone" class="form-control" placeholder="+225 01 23 45 67">
                        <i class="fas fa-phone input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" class="form-control" placeholder="jean@example.com">
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Photo (optionnel)</label>
                    <div class="input-wrapper">
                        <input type="file" name="photo" class="form-control" accept="image/*" onchange="previewPhoto(event)">
                        <i class="fas fa-camera input-icon"></i>
                    tooltip="Max 2 Mo">
                    </div>
                    <img id="photo-preview" class="photo-preview" alt="Aperçu">
                </div>

                <?php if ($message && $alert_type === 'success'): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <div class="nav-buttons">
                    <button type="button" class="btn btn-prev" onclick="prevSlide(2)"><i class="fas fa-arrow-left me-1"></i> Retour</button>
                    <button type="submit" class="btn btn-register">Terminer <i class="fas fa-check ms-1"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        © 2025 <a href="#">Soutra+</a>
    </div>
</div>

<script>
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.progress-dot');

    function showSlide(n) {
        slides.forEach((s, i) => {
            s.classList.remove('active');
            dots[i].classList.remove('active');
        });
        document.getElementById(`slide${n}`).classList.add('active');
        dots[n - 1].classList.add('active');
    }

    function nextSlide(n) {
        const current = document.querySelector('.slide.active');
        const inputs = current.querySelectorAll('input[required]');
        let valid = true;
        inputs.forEach(i => { if (!i.value.trim()) valid = false; });
        if (valid) {
            // Sauvegarde temporaire
            if (n === 3) {
                document.getElementById('final_id').value = document.querySelector('[name="utilisateur_id"]').value;
                document.getElementById('final_nom').value = document.querySelector('[name="nom_prenom"]').value;
                document.getElementById('final_login').value = document.querySelector('[name="login"]').value;
                document.getElementById('final_mdp').value = document.querySelector('[name="mdp"]').value;
            }
            showSlide(n);
        } else {
            alert('Veuillez remplir tous les champs.');
        }
    }

    function prevSlide(n) {
        showSlide(n);
    }

    function previewPhoto(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('photo-preview');
        if (file) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                preview.src = ev.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    // Focus animation
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', () => input.style.transform = 'scale(1.02)');
        input.addEventListener('blur', () => input.style.transform = 'scale(1)');
    });
</script>
</body>
</html>