<?php
session_start();
require '../../database/database.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: ../../index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT h.*, 
           COUNT(r.code_reservation) as total_reservations
    FROM hotels h
    LEFT JOIN reservations r ON h.code_hotel = r.code_hotel
    WHERE h.code_hotel = ?
    GROUP BY h.code_hotel
");
$stmt->execute([$id]);
$hotel = $stmt->fetch();

if (!$hotel) {
    echo "<h2>Hôtel non trouvé</h2>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($hotel['nom_hotel']) ?> | Soutra+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .hotel-header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('<?= $hotel['photo_principale'] ?: '../../assets/images/default-hotel.jpg' ?>') center/cover;
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        .stars { color: #ffc107; font-size: 1.3rem; }
        .price { font-size: 1.5rem; font-weight: 700; color: #0d6efd; }
    </style>
</head>
<body>
    <?php include '../../config/dashboard.php'; ?>

    <div class="hotel-header">
        <h1><?= htmlspecialchars($hotel['nom_hotel']) ?></h1>
        <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($hotel['ville']) ?></p>
        <p class="stars">
            <?php for($i=0; $i<$hotel['etoiles']; $i++) echo '★'; ?>
        </p>
        <p class="price"><?= number_format($hotel['prix_nuit'], 0, ',', ' ') ?> FCFA / nuit</p>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <h3>Description</h3>
                <p><?= nl2br(htmlspecialchars($hotel['description'])) ?></p>

                <h3>Services</h3>
                <ul class="list-group">
                    <?php
                    $services = explode(',', $hotel['services']);
                    foreach ($services as $s) {
                        echo "<li class='list-group-item'><i class='fas fa-check text-success'></i> " . trim($s) . "</li>";
                    }
                    ?>
                </ul>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Réservations</h5>
                        <p><strong><?= $hotel['total_reservations'] ?></strong> clients ont réservé</p>
                        <a href="reserver.php?hotel=<?= $hotel['code_hotel'] ?>" class="btn btn-primary w-100">
                            <i class="fas fa-calendar-check"></i> Réserver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>