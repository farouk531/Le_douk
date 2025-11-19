<?php
//session_start();
require "database/database.php";

// ==================== SUPPRESSION ====================
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM factures WHERE code_facture = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['message'] = "Facture supprimée avec succès.";
    } catch (Exception $e) {
        $_SESSION['message'] = "Erreur lors de la suppression : " . $e->getMessage();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ==================== AJOUT / MODIFICATION ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['print'])) {
    $action = $_POST['action'] ?? '';
    $code_facture = trim($_POST['code_facture']);
    $titre_facture = trim($_POST['titre_facture']);
    $date_facture = $_POST['date_facture'];
    $montant_ht = $_POST['montant_ht'];
    $montant_ttc = $_POST['montant_ttc'];
    $taux_taxes = $_POST['taux_taxes'];
    $type_taxes = trim($_POST['type_taxes']);
    $etat_facture = $_POST['etat_facture'];
    $code_client = trim($_POST['code_client']);

    try {
        if ($action === 'add') {
            $sql = "INSERT INTO factures
                    (code_facture, titre_facture, date_facture, montant_ht, montant_ttc, taux_taxes, type_taxes, etat_facture, code_client)
                    VALUES (?,?,?,?,?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$code_facture, $titre_facture, $date_facture, $montant_ht, $montant_ttc, $taux_taxes, $type_taxes, $etat_facture, $code_client]);
            $_SESSION['message'] = "Facture créée avec succès.";
        }
        if ($action === 'update') {
            $sql = "UPDATE factures SET
                    code_facture = ?, titre_facture = ?, date_facture = ?, montant_ht = ?, montant_ttc = ?,
                    taux_taxes = ?, type_taxes = ?, etat_facture = ?, code_client = ?
                    WHERE code_facture = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$code_facture, $titre_facture, $date_facture, $montant_ht, $montant_ttc, $taux_taxes, $type_taxes, $etat_facture, $code_client, $_POST['old_code']]);
            $_SESSION['message'] = "Facture modifiée avec succès.";
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Erreur : " . $e->getMessage();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ==================== IMPRESSION PDF LUXE A4 ====================
if (isset($_GET['print'])) {
    $code = $_GET['print'];

    // Récupération de la facture + infos client
    $stmt = $pdo->prepare("
        SELECT f.*, c.nom_prenom_client AS client_nom, c.telephone_client
        FROM factures f
        LEFT JOIN clients c ON f.code_client = c.code_client
        WHERE f.code_facture = ?
    ");
    $stmt->execute([$code]);
    $f = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$f) die("Facture non trouvée");

    ob_start();
    require_once 'libraries/fpdf/fpdf.php';

    function formatMoney($amount) {
        return number_format((float)$amount, 0, ',', ' ') . ' FCFA';
    }

    // === CLASSE PDF LUXE (avec RoundedRect inclus) ===
    class PDF extends FPDF
    {
        function RoundedRect($x, $y, $w, $h, $r, $style = '')
        {
            $k = $this->k; $hp = $this->h;
            if($style=='F') $op='f';
            elseif($style=='FD' || $style=='DF') $op='B';
            else $op='S';
            $MyArc = 4/3 * (sqrt(2) - 1);
            $this->_out(sprintf('%.2F %.2F m', ($x+$r)*$k, ($hp-$y)*$k ));
            $xc = $x+$w-$r; $yc = $y+$r;
            $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-$y)*$k ));
            $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);
            $xc = $x+$w-$r; $yc = $y+$h-$r;
            $this->_out(sprintf('%.2F %.2F l', ($x+$w)*$k, ($hp-$yc)*$k));
            $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);
            $xc = $x+$r; $yc = $y+$h-$r;
            $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-($y+$h))*$k));
            $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);
            $xc = $x+$r; $yc = $y+$r;
            $this->_out(sprintf('%.2F %.2F l', ($x)*$k, ($hp-$yc)*$k ));
            $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
            $this->_out($op);
        }
        function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
        {
            $h = $this->h;
            $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ',
                $x1*$this->k, ($h-$y1)*$this->k,
                $x2*$this->k, ($h-$y2)*$this->k,
                $x3*$this->k, ($h-$y3)*$this->k));
        }

        function Header()
        {
            $this->SetFillColor(0, 70, 130);
            $this->Rect(0, 0, 210, 40, 'F');
            $this->SetFillColor(0, 100, 180);
            $this->Rect(0, 0, 210, 15, 'F');

            $this->SetTextColor(255, 255, 255);
            $this->SetFont('Arial', 'B', 26);
            $this->SetY(12);
            $this->Cell(0, 10, 'SOUTRA+', 0, 1, 'C');

            $this->SetFont('Arial', '', 11);
            $this->SetTextColor(220, 230, 255);
            $this->Cell(0, 6, 'Hôtel & Résidences de Luxe • Cocody - Riviera Golf • Abidjan', 0, 1, 'C');
            $this->Cell(0, 6, 'Tél : +225 27 22 33 44 55 • contact@soutra.ci • www.soutra.ci', 0, 1, 'C');

            $this->SetDrawColor(255, 215, 0);
            $this->SetLineWidth(1.5);
            $this->Line(20, 45, 190, 45);
            $this->Ln(15);
        }

        function Footer()
        {
            $this->SetY(-45);
            $this->SetDrawColor(255, 215, 0);
            $this->SetLineWidth(0.8);
            $this->Line(20, $this->GetY(), 190, $this->GetY());
            $this->Ln(8);
            $this->SetFont('Arial', 'I', 10);
            $this->SetTextColor(100, 100, 100);
            $this->Cell(0, 8, 'Merci pour votre confiance et votre fidélité', 0, 1, 'C');
            $this->SetFont('Arial', '', 9);
            $this->Cell(0, 8, 'Facture générée le ' . date('d/m/Y à H:i'), 0, 0, 'C');
        }
    }

    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetMargins(20, 20, 20);

    // Titre
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->SetTextColor(0, 70, 130);
    $pdf->Cell(0, 15, 'FACTURE OFFICIELLE', 0, 1, 'C');
    $pdf->Ln(8);

    // Infos facture
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(55, 10, 'N° Facture :', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->SetTextColor(0, 90, 170);
    $pdf->Cell(0, 10, $f['code_facture'], 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(55, 10, 'Date :', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, date('d F Y', strtotime($f['date_facture'])), 0, 1);
    $pdf->Ln(10);

    // Bloc client
    $pdf->RoundedRect(20, $pdf->GetY(), 170, 35, 8, 'D');
    $pdf->SetFillColor(240, 248, 255);
    $pdf->Rect(20, $pdf->GetY(), 170, 35, 'F');
    $pdf->SetY($pdf->GetY() + 5);

    $pdf->SetFont('Arial', 'B', 13);
    $pdf->SetTextColor(0, 80, 150);
    $pdf->Cell(0, 8, 'CLIENT', 0, 1, 'L');

    $pdf->SetFont('Arial', '', 12);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Cell(50, 8, '   Nom complet :', 0, 0);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, $f['client_nom'] ?? 'Non renseigné', 0, 1);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(50, 8, '   Téléphone :', 0, 0);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, $f['telephone_client'] ?? '—', 0, 1);
    $pdf->Ln(10);

    // Tableau
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(0, 80, 150);
    $pdf->Cell(0, 10, 'DÉTAIL DE LA FACTURE', 0, 1, 'L');

    $pdf->SetFillColor(0, 100, 180);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(110, 12, ' Libellé', 1, 0, 'L', true);
    $pdf->Cell(60, 12, ' Montant', 1, 1, 'R', true);

    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(110, 11, ' ' . $f['titre_facture'], 1, 0, 'L');
    $pdf->Cell(60, 11, formatMoney($f['montant_ht']), 1, 1, 'R');

    $taxe = $f['montant_ttc'] - $f['montant_ht'];
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(110, 11, ' ' . $f['type_taxes'] . ' (' . $f['taux_taxes'] . '%)', 1, 0, 'L');
    $pdf->Cell(60, 11, formatMoney($taxe), 1, 1, 'R');

    // Total
    $pdf->SetFillColor(0, 120, 200);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(110, 14, ' TOTAL À PAYER', 1, 0, 'L', true);
    $pdf->SetFont('Arial', 'B', 18);
    $pdf->Cell(60, 14, formatMoney($f['montant_ttc']), 1, 1, 'R', true);
    $pdf->Ln(15);

    // État
    $pdf->SetFont('Arial', '', 12);
    $pdf->SetTextColor(70, 70, 70);
    $pdf->Cell(55, 10, 'État de la facture :', 0, 0);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, ucfirst($f['etat_facture']), 0, 1);

    $pdf->Ln(20);
    $pdf->SetFont('Arial', 'I', 11);
    $pdf->SetTextColor(80, 80, 80);
    $pdf->Cell(0, 10, 'Cachet de l\'établissement & Signature', 0, 1, 'R');

    ob_end_clean();
    $pdf->Output('I', 'Facture_' . $f['code_facture'] . '.pdf');
    exit;
}

// ==================== LISTE FACTURES ====================
$stmt = $pdo->query("SELECT * FROM factures ORDER BY date_facture DESC");
$factures = $stmt->fetchAll();

$message = $_SESSION['message'] ?? '';
$alert_type = str_starts_with($message, 'Erreur') ? 'danger' : 'success';
if ($message) unset($_SESSION['message']);

$user_name = "Jean Dupont";
$user_role = "Administrateur";
$user_photo = "https://via.placeholder.com/160x160/007bff/ffffff?text=JD";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soutra+ | Gestion des Factures</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .user-panel img { width: 2.1rem; height: 2.1rem; object-fit: cover; }
        .nav-sidebar .nav-link { border-radius: 0.25rem; }
        .nav-treeview .nav-link { padding-left: 2.5rem; }
        .badge { font-size: 0.85em; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include 'config/dashboard.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Gestion des Factures</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                            <li class="breadcrumb-item active">Factures</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php if ($message): ?>
                    <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Liste des factures</h3>
                        <div>
                            <button class="btn btn-primary" id="addBtn">Ajouter une facture</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Code</th>
                                        <th>Titre</th>
                                        <th>Date</th>
                                        <th>Montant HT</th>
                                        <th>Montant TTC</th>
                                        <th>État</th>
                                        <th>Client</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($factures as $f):
                                        $status = strtolower(trim($f['etat_facture']));
                                    ?>
                                    <tr data-status="<?= $status ?>">
                                        <td><strong><?= htmlspecialchars($f['code_facture']) ?></strong></td>
                                        <td><?= htmlspecialchars($f['titre_facture']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($f['date_facture'])) ?></td>
                                        <td><?= number_format($f['montant_ht'], 0, ',', ' ') ?> FCFA</td>
                                        <td><strong><?= number_format($f['montant_ttc'], 0, ',', ' ') ?> FCFA</strong></td>
                                        <td>
                                            <span class="badge bg-<?= $f['etat_facture']=='Payée'?'success':($f['etat_facture']=='Annulée'?'danger':'warning') ?>">
                                                <?= htmlspecialchars($f['etat_facture']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($f['code_client']) ?></td>
                                        <td>
                                            <button class="btn btn-warning btn-sm edit-btn"
                                                data-bs-code="<?= htmlspecialchars($f['code_facture']) ?>"
                                                data-bs-titre="<?= htmlspecialchars($f['titre_facture']) ?>"
                                                data-bs-date="<?= $f['date_facture'] ?>"
                                                data-bs-ht="<?= $f['montant_ht'] ?>"
                                                data-bs-ttc="<?= $f['montant_ttc'] ?>"
                                                data-bs-taux="<?= $f['taux_taxes'] ?>"
                                                data-bs-type="<?= htmlspecialchars($f['type_taxes']) ?>"
                                                data-bs-etat="<?= $f['etat_facture'] ?>"
                                                data-bs-client="<?= htmlspecialchars($f['code_client']) ?>">
                                                Modifier
                                            </button>
                                            <a href="?print=<?= urlencode($f['code_facture']) ?>" target="_blank"
                                               class="btn btn-success btn-sm">Imprimer PDF</a>
                                            <a href="?delete=<?= urlencode($f['code_facture']) ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Supprimer cette facture ?');">
                                                Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- MODAL (inchangé) -->
<div class="modal fade" id="factureModal" tabindex="-1"> ... </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    // Ton script modal et filtres (inchangé)
    // ...
</script>
</body>
</html>