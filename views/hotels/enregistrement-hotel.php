<?php
//session_start();
require_once __DIR__ . '/../../database/database.php';

// ==================== SUPPRESSION ====================
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM hotels WHERE code_hotel = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['message'] = "Hôtel supprimé avec succès.";
    } catch (Exception $e) {
        $_SESSION['message'] = "Erreur lors de la suppression : impossible de supprimer un hôtel avec des chambres réservées.";
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ==================== AJOUT / MODIFICATION ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $code = trim($_POST['code_hotel']);
    $nom = trim($_POST['nom_hotel']);
    $type = trim($_POST['type_hotel']);
    $latitude = trim($_POST['latitude_hotel']);
    $longitude = trim($_POST['longitude_hotel']);
    $pays = trim($_POST['pays_hotel']);
    $ville = trim($_POST['ville_hotel']);
    $quartier = trim($_POST['quartier_hotel']);
    $adresse = trim($_POST['adresse_hotel']);
    $telephone = trim($_POST['telephone_hotel']);
    $email = trim($_POST['email_hotel']);
    $observation = $_POST['observation_hotel'];
    $etat = trim($_POST['etat_hotel']);

    try {
        if ($action === 'add') {
            $sql = "INSERT INTO hotels (code_hotel, nom_hotel, type_hotel, latitude_hotel, longitude_hotel,
                     pays_hotel, ville_hotel, quartier_hotel, adresse_hotel, telephone_hotel, email_hotel,
                     observation_hotel, etat_hotel)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$code, $nom, $type, $latitude, $longitude, $pays, $ville, $quartier, $adresse, $telephone, $email, $observation, $etat]);
            $_SESSION['message'] = "Hôtel ajouté avec succès.";
        }
        if ($action === 'update') {
            $sql = "UPDATE hotels SET nom_hotel=?, type_hotel=?, latitude_hotel=?, longitude_hotel=?,
                    pays_hotel=?, ville_hotel=?, quartier_hotel=?, adresse_hotel=?,
                    telephone_hotel=?, email_hotel=?, observation_hotel=?, etat_hotel=?
                    WHERE code_hotel=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $type, $latitude, $longitude, $pays, $ville, $quartier, $adresse, $telephone, $email, $observation, $etat, $code]);
            $_SESSION['message'] = "Hôtel modifié avec succès.";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Erreur : " . $e->getMessage();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ==================== LISTE HÔTELS ====================
$stmt = $pdo->query("SELECT * FROM hotels ORDER BY nom_hotel");
$hotels = $stmt->fetchAll();

// ==================== MESSAGE FLASH ====================
$message = $_SESSION['message'] ?? '';
$alert_type = str_starts_with($message, 'Erreur') ? 'danger' : 'success';
if ($message) unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soutra+ | Gestion des Hôtels</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .action-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: nowrap;
        }
        .action-group .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            min-width: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .action-group .btn i { font-size: 1rem; }
        @media (max-width: 768px) {
            .action-group {
                flex-direction: column;
                gap: 8px;
            }
            .action-group .btn {
                min-width: 100%;
            }
        }
        .table-actions { text-align: center; white-space: nowrap; }
        .badge { font-weight: 600; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include __DIR__ . '/../../config/dashboard.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 align-items-center">
                    <div class="col-sm-6">
                        <h1>Gestion des Hôtels</h1>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button class="btn btn-primary btn-lg" id="addBtn">
                            <i class="fas fa-hotel"></i> Ajouter un hôtel
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Message Flash -->
                <?php if ($message): ?>
                    <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show">
                        <i class="fas fa-<?= $alert_type === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">
                            <i class="fas fa-building"></i> Liste complète des hôtels (<?= count($hotels) ?>)
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Code</th>
                                        <th>Nom de l'hôtel</th>
                                        <th>Type</th>
                                        <th>Ville</th>
                                        <th>Téléphone</th>
                                        <th>Email</th>
                                        <th>État</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($hotels as $h): ?>
                                        <tr>
                                            <td><strong class="text-primary"><?= htmlspecialchars($h['code_hotel']) ?></strong></td>
                                            <td class="fw-bold"><?= htmlspecialchars($h['nom_hotel']) ?></td>
                                            <td>
                                                <span class="badge bg-gradient-primary">
                                                    <?= ucfirst(htmlspecialchars($h['type_hotel'] ?? 'Standard')) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($h['ville_hotel']) ?></td>
                                            <td><?= htmlspecialchars($h['telephone_hotel']) ?></td>
                                            <td><small><?= htmlspecialchars($h['email_hotel']) ?></small></td>
                                            <td>
                                                <span class="badge bg-<?= $h['etat_hotel'] === 'actif' ? 'success' : 'secondary' ?> fs-6">
                                                    <?= ucfirst($h['etat_hotel']) ?>
                                                </span>
                                            </td>
                                            <td class="table-actions">
                                                <div class="action-group">
                                                    <button class="btn btn-warning edit-btn" title="Modifier l'hôtel"
                                                        data-bs-code="<?= htmlspecialchars($h['code_hotel']) ?>"
                                                        data-bs-nom="<?= htmlspecialchars($h['nom_hotel']) ?>"
                                                        data-bs-type="<?= htmlspecialchars($h['type_hotel']) ?>"
                                                        data-bs-lat="<?= htmlspecialchars($h['latitude_hotel']) ?>"
                                                        data-bs-lng="<?= htmlspecialchars($h['longitude_hotel']) ?>"
                                                        data-bs-pays="<?= htmlspecialchars($h['pays_hotel']) ?>"
                                                        data-bs-ville="<?= htmlspecialchars($h['ville_hotel']) ?>"
                                                        data-bs-quartier="<?= htmlspecialchars($h['quartier_hotel']) ?>"
                                                        data-bs-adresse="<?= htmlspecialchars($h['adresse_hotel']) ?>"
                                                        data-bs-tel="<?= htmlspecialchars($h['telephone_hotel']) ?>"
                                                        data-bs-email="<?= htmlspecialchars($h['email_hotel']) ?>"
                                                        data-bs-obs="<?= htmlspecialchars($h['observation_hotel']) ?>"
                                                        data-bs-etat="<?= htmlspecialchars($h['etat_hotel']) ?>">
                                                        <i class="fas fa-edit"></i> Modifier
                                                    </button>
                                                    <a href="? =<?= urlencode($h['code_hotel']) ?>"
                                                       class="btn btn-danger"
                                                       title="Supprimer cet hôtel"
                                                       onclick="return confirm('⚠️ Supprimer définitivement cet hôtel ?\n\nToutes les chambres et réservations associées seront affectées !');">
                                                        <i class="fas fa-trash-alt"></i> Supprimer
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-center text-muted">
                        <em><?= count($hotels) ?> hôtel<?= count($hotels) > 1 ? 's' : '' ?> enregistré<?= count($hotels) > 1 ? 's' : '' ?></em>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="hotelModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Ajouter un hôtel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="hotelForm" method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <div class="row g-3">
                        <div class="col-md-4"><label>Code hôtel <span class="text-danger">*</span></label><input type="text" name="code_hotel" id="code_hotel" class="form-control" required></div>
                        <div class="col-md-8"><label>Nom complet <span class="text-danger">*</span></label><input type="text" name="nom_hotel" id="nom_hotel" class="form-control" required></div>
                        <div class="col-md-6"><label>Type / Catégorie</label><input type="text" name="type_hotel" id="type_hotel" class="form-control" placeholder="Ex: 4 étoiles, Résidence, Boutique..."></div>
                        <div class="col-md-6"><label>État <span class="text-danger">*</span></label>
                            <select name="etat_hotel" id="etat_hotel" class="form-select" required>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label>Pays <span class="text-danger">*</span></label><input type="text" name="pays_hotel" id="pays_hotel" class="form-control" required></div>
                        <div class="col-md-6"><label>Ville <span class="text-danger">*</span></label><input type="text" name="ville_hotel" id="ville_hotel" class="form-control" required></div>
                        <div class="col-md-6"><label>Quartier</label><input type="text" name="quartier_hotel" id="quartier_hotel" class="form-control"></div>
                        <div class="col-md-6"><label>Adresse complète</label><input type="text" name="adresse_hotel" id="adresse_hotel" class="form-control"></div>
                        <div class="col-md-6"><label>Téléphone <span class="text-danger">*</span></label><input type="text" name="telephone_hotel" id="telephone_hotel" class="form-control" required></div>
                        <div class="col-md-6"><label>Email <span class="text-danger">*</span></label><input type="email" name="email_hotel" id="email_hotel" class="form-control" required></div>
                        <div class="col-md-6"><label>Latitude</label><input type="text" name="latitude_hotel" id="latitude_hotel" class="form-control" placeholder="Ex: 6.165400"></div>
                        <div class="col-md-6"><label>Longitude</label><input type="text" name="longitude_hotel" id="longitude_hotel" class="form-control" placeholder="Ex: 1.231500"></div>
                        <div class="col-12"><label>Observations / Services</label><textarea name="observation_hotel" id="observation_hotel" class="form-control" rows="3" placeholder="Piscine, WiFi gratuit, restaurant, parking..."></textarea></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-save"></i> Sauvegarder l'hôtel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    const modal = new bootstrap.Modal('#hotelModal');

    document.getElementById('addBtn').addEventListener('click', () => {
        document.getElementById('hotelForm').reset();
        document.getElementById('modalTitle').innerText = 'Ajouter un hôtel';
        document.getElementById('formAction').value = 'add';
        document.getElementById('code_hotel').readOnly = false;
        modal.show();
    });

    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('modalTitle').innerText = 'Modifier l\'hôtel';
            document.getElementById('formAction').value = 'update';
            document.getElementById('code_hotel').value = this.dataset.bsCode;
            document.getElementById('code_hotel').readOnly = true;
            document.getElementById('nom_hotel').value = this.dataset.bsNom;
            document.getElementById('type_hotel').value = this.dataset.bsType;
            document.getElementById('latitude_hotel').value = this.dataset.bsLat;
            document.getElementById('longitude_hotel').value = this.dataset.bsLng;
            document.getElementById('pays_hotel').value = this.dataset.bsPays;
            document.getElementById('ville_hotel').value = this.dataset.bsVille;
            document.getElementById('quartier_hotel').value = this.dataset.bsQuartier;
            document.getElementById('adresse_hotel').value = this.dataset.bsAdresse;
            document.getElementById('telephone_hotel').value = this.dataset.bsTel;
            document.getElementById('email_hotel').value = this.dataset.bsEmail;
            document.getElementById('observation_hotel').value = this.dataset.bsObs;
            document.getElementById('etat_hotel').value = this.dataset.bsEtat;
            modal.show();
        });
    });
</script>
</body>
</html>