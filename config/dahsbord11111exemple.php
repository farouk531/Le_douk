<?php
// config/dashboard.php
$user_name = "Jean Dupont";
$user_role = "Administrateur";
$user_photo = "https://via.placeholder.com/160x160/007bff/ffffff?text=JD";

function old_url($path = '') {
    $base = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER["PHP_SELF"]), '/');
    return $base . $path;
}
?>

<!-- ==================== NAVBAR (inchangée - déjà parfaite) ==================== -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0 shadow-sm">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="index.php" class="nav-link fw-semibold">Accueil</a>
        </li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" data-bs-toggle="dropdown">
                <img src="data:<?php echo $_SESSION['type_photo'] ?? 'image/jpeg'; ?>;base64,<?php echo base64_encode($_SESSION['photo'] ?? ''); ?>"
                     class="rounded-circle border border-white shadow-sm"
                     alt="User" style="width: 38px; height: 38px; object-fit: cover;">
                <span class="ms-2 fw-semibold d-none d-md-inline"><?= htmlspecialchars($_SESSION['nom_prenom'] ?? 'Utilisateur') ?></span>
                <i class="fas fa-chevron-down ms-1 text-muted small d-none d-lg-inline"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-0 overflow-hidden" style="min-width: 280px; border-radius: 16px;">
                <div class="bg-gradient-primary text-white text-center py-5 position-relative overflow-hidden">
                    <div class="position-relative d-inline-block">
                        <img src="data:<?php echo $_SESSION['type_photo'] ?? 'image/jpeg'; ?>;base64,<?php echo base64_encode($_SESSION['photo'] ?? ''); ?>"
                             class="rounded-circle border border-white border-5 shadow-lg" style="width: 90px; height: 90px; object-fit: cover;">
                        <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-white" style="width: 26px; height: 26px;"></div>
                    </div>
                    <h6 class="mt-3 fw-bold fs-5"><?= htmlspecialchars($_SESSION['nom_prenom'] ?? 'Utilisateur') ?></h6>
                    <p class="mb-0 small opacity-90"> <?= htmlspecialchars($_SESSION['role'] ?? 'Membre') ?></p>
                </div>
                <div class="p-3 bg-white">
                    <a href="#" class="d-block text-decoration-none py-3 px-3 rounded hover-bg-light"><i class="fas fa-user-circle text-primary me-3"></i> Mon Profil</a>
                    <a href="#" class="d-block text-decoration-none py-3 px-3 rounded hover-bg-light"><i class="fas fa-cog text-muted me-3"></i> Paramètres</a>
                    <hr class="my-2">
                    <a href="<?= old_url('/utilisateur/deconnexion') ?>" class="d-block text-decoration-none text-danger py-3 px-3 rounded hover-bg-danger text-white fw-bold">
                        <i class="fas fa-sign-out-alt me-3"></i> Déconnexion
                    </a>
                </div>
                <div class="text-center py-2 bg-light small text-muted border-top">Connecté le <?= date('d/m/Y à H:i') ?></div>
            </div>
        </li>
    </ul>
</nav>

<!-- ==================== SIDEBAR LUXURY DARK GLASS 2025 ==================== -->
<aside class="main-sidebar elevation-4" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px); border-right: 1px solid rgba(255,255,255,0.08); min-height: 100vh;">
    <!-- Logo premium avec effet néon -->
    <a href="index.php" class="brand-link text-center py-5 position-relative overflow-hidden">
        <div class="position-relative">
            <span class="brand-text fw-black text-white" style="font-size: 2.4rem; letter-spacing: 3px; text-shadow: 0 0 20px rgba(34,211,238,0.8);">
                SOUTRA<span class="text-cyan" style="text-shadow: 0 0 30px #06d6d4;">+</span>
            </span>
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, transparent, rgba(6,214,212,0.15), transparent); animation: shimmer 4s infinite;"></div>
        </div>
    </a>

    <div class="sidebar px-3 pt-4">
        <!-- Profil utilisateur -->
        <div class="text-center mb-5">
            <div class="position-relative d-inline-block">
                <img src="data:<?php echo $_SESSION['type_photo'] ?? 'image/jpeg'; ?>;base64,<?php echo base64_encode($_SESSION['photo'] ?? ''); ?>"
                     class="rounded-circle border border-4 border-cyan shadow-lg img-glass"
                     style="width: 110px; height: 110px; object-fit: cover;">
                <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-4 border-slate-900" style="width: 32px; height: 32px; box-shadow: 0 0 20px #10b981;"></div>
            </div>
            <h5 class="text-white fw-bold mt-3 mb-1"><?= htmlspecialchars($_SESSION['nom_prenom'] ?? $user_name) ?></h5>
            <div class="badge bg-cyan text-dark px-4 py-2 fw-bold text-uppercase letter-spacing-1">
                <?= htmlspecialchars($_SESSION['role'] ?? $user_role) ?>
            </div>
        </div>

        <!-- Menu principal -->
        <nav class="mt-4">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item mb-2">
                    <a href="<?= old_url('/utilisateur/dashboard') ?>" class="nav-link glass-card <?= strpos($_SERVER['REQUEST_URI'],'dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-gauge-high text-cyan pulse-icon"></i>
                        <p class="fw-semibold">Tableau de bord</p>
                        <span class="right badge bg-cyan glow">Live</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link glass-card">
                        <i class="nav-icon fas fa-bed text-info"></i>
                        <p class="fw-semibold">Chambres <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview pl-4">
                        <li class="nav-item"><a href="<?= old_url('/chambre/enregistrement') ?>" class="nav-link sub-item"><i class="fas fa-plus-circle text-success"></i> Ajouter</a></li>
                        <li class="nav-item"><a href="<?= old_url('/chambre/liste') ?>" class="nav-link sub-item"><i class="fas fa-list-ul text-warning"></i> Liste complète</a></li>
                    </ul>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link glass-card">
                        <i class="nav-icon fas fa-calendar-check text-success"></i>
                        <p class="fw-semibold">Réservations <i class="fas fa-angle-left right"></i></p>
                        <span class="right badge bg-danger glow pulse">18</span>
                    </a>
                    <ul class="nav nav-treeview pl-4">
                        <li class="nav-item"><a href="<?= old_url('/reservation/enregistrement') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Nouvelle</a></li>
                        <li class="nav-item"><a href="<?= old_url('/reservation/reservation_par_hotel') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Par hôtel</a></li>
                        <li class="nav-item"><a href="<?= old_url('/reservation/reservation_par_chambre') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Par chambre</a></li>
                        <li class="nav-item"><a href="<?= old_url('/reservation/chambre_occupee_periode') ?>" class="nav-link sub-item"><i class="far fa-circle text-info"></i> Occupées</a></li>
                        <li class="nav-item"><a href="<?= old_url('/reservation/liste_chambre_libre_periode') ?>" class="nav-link sub-item"><i class="far fa-circle text-success"></i> Libres</a></li>
                        <li class="nav-item"><a href="<?= old_url('/reservation/liste_reservation_facture') ?>" class="nav-link sub-item"><i class="far fa-circle text-purple"></i> Factures</a></li>
                    </ul>
                </li>

                <li class="nav-item mb-2"><a href="<?= old_url('/clients/enregistrement') ?>" class="nav-link glass-card"><i class="nav-icon fas fa-users text-warning"></i><p class="fw-semibold">Clients</p></a></li>
                <li class="nav-item mb-2"><a href="<?= old_url('/document/enregistrement') ?>" class="nav-link glass-card"><i class="nav-icon fas fa-file-alt text-info"></i><p class="fw-semibold">Documents</p></a></li>
                <li class="nav-item mb-2"><a href="<?= old_url('/facture/enregistrement') ?>" class="nav-link glass-card"><i class="nav-icon fas fa-file-invoice-dollar text-success"></i><p class="fw-semibold">Factures</p></a></li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link glass-card">
                        <i class="nav-icon fas fa-users-cog text-purple"></i>
                        <p class="fw-semibold">Utilisateurs <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview pl-4">
                        <li class="nav-item"><a href="<?= old_url('/utilisateur/enregistrement') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Gestion</a></li>
                    </ul>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link glass-card">
                        <i class="nav-icon fas fa-exchange-alt text-cyan"></i>
                        <p class="fw-semibold">Transactions <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview pl-4">
                        <li class="nav-item"><a href="<?= old_url('/transaction/enregistrement') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Paiements</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/transaction_facture') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Par facture</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/transaction_type') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Par type</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/impression') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Reçus</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/rapport') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Rapports</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/solde_caisse') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Caisse</a></li>
                        <li class="nav-item"><a href="<?= old_url('/transaction/solde_client') ?>" class="nav-link sub-item"><i class="far fa-circle"></i> Clients</a></li>
                    </ul>
                </li>

                <li class="nav-item mb-2"><a href="<?= old_url('/album/enregistrement') ?>" class="nav-link glass-card"><i class="nav-icon fas fa-images text-pink"></i><p class="fw-semibold">Albums</p></a></li>
                <li class="nav-item mb-2"><a href="<?= old_url('/hotel/enregistrement') ?>" class="nav-link glass-card"><i class="nav-icon fas fa-hotel text-orange"></i><p class="fw-semibold">Hôtels</p></a></li>

                <div class="mt-5 pt-4 border-top border-white border-opacity-10">
                    <p class="text-cyan text-uppercase small fw-bold ps-3 mb-3">Configuration</p>
                    <li class="nav-item">
                        <a href="#" class="nav-link glass-card">
                            <i class="nav-icon fas fa-cogs text-secondary"></i>
                            <p class="fw-semibold">Paramètres système</p>
                        </a>
                    </li>
                </div>
            </ul>
        </nav>
    </div>
</aside>

<!-- CSS LUXURY DARK GLASS 2025 -->
<style>
    @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
    @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.6; } }
    .pulse-icon { animation: pulse 2s infinite; }
    .glow { box-shadow: 0 0 20px currentColor; }

    .glass-card {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 14px 18px !important;
        margin: 6px 0;
        transition: all 0.4s ease;
        color: #e2e8f0 !important;
        font-weight: 600;
    }
    .glass-card:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        border-color: #06d6d4;
    }
    .glass-card.active {
        background: linear-gradient(135deg, #06d6d4, #0891b2);
        color: white !important;
        font-weight: bold;
        box-shadow: 0 0 30px rgba(6,214,212,0.6);
    }
    .sub-item {
        padding: 10px 20px !important;
        border-radius: 12px;
        margin: 4px 0;
        color: #cbd5e1;
        transition: all 0.3s;
    }
    .sub-item:hover {
        background: rgba(255,255,255,0.1);
        color: white;
        padding-left: 28px !important;
    }
    .img-glass { box-shadow: 0 8px 32px rgba(0,0,0,0.5); }
    .text-cyan { color: #06d6d4 !important; }
    .text-pink { color: #ec4899 !important; }
    .text-orange { color: #fb923c !important; }
    .letter-spacing-1 { letter-spacing: 1px; }
    .bg-gradient-primary { background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; }
    .hover-bg-light:hover { background-color: #f1f5f9 !important; }
    .hover-bg-danger:hover { background-color: #dc3545 !important; color: white !important; }
</style>