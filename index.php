<?php
session_start();

// ==== PARTIE AJAX : on renvoie du JSON PUR SI ?q= EST PRÉSENT ====
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    require 'database/database.php';
    
    $q = '%' . trim($_GET['q']) . '%';
    
    try {
        $stmt = $pdo->prepare("
            SELECT nom_hotel, ville_hotel 
            FROM hotels 
            WHERE nom_hotel LIKE ? OR ville LIKE ?
            ORDER BY nom_hotel ASC
            LIMIT 10
        ");
        $stmt->execute([$q, $q]);
        $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($hotels);
        exit;
    } catch (Exception $e) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutra+ | Hôtels de Luxe en Côte d'Ivoire</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {--primary:#2563eb;--light:#3b82f6;--dark:#1e293b;--text:#475569;--border:#e2e8f0}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Poppins',sans-serif;background:#fff;height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}
        .hero{text-align:center;max-width:800px;width:100%}
        .logo{font-size:4.5rem;font-weight:700;background:linear-gradient(135deg,var(--primary),var(--light));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .tagline{font-size:1.4rem;color:var(--text);margin-bottom:2rem}
        .search-container{position:relative;max-width:750px;margin:0 auto 2rem}
        .search-box{display:flex;background:#fff;border:1px solid var(--border);border-radius:0.75rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);overflow:hidden}
        #search-input{flex:1;height:56px;padding:0 1rem;font-size:1.1rem;border:none;outline:none}
        .search-btn{height:56px;width:140px;background:var(--primary);color:white;border:none;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem}
        .search-btn:hover{background:var(--light)}
        .suggestions{position:absolute;top:100%;left:0;right:0;background:white;border:1px solid var(--border);border-top:none;border-radius:0 0 0.75rem 0.75rem;max-height:400px;overflow-y:auto;z-index:1000;display:none;box-shadow:0 10px 25px rgba(0,0,0,0.1)}
        .suggestions.show{display:block}
        .suggestion-item{padding:1rem 1.2rem;border-bottom:1px solid #f8f9fa;cursor:pointer;display:flex;justify-content:space-between;align-items:center;transition:background .2s}
        .suggestion-item:hover{background:#f0f9ff}
        .suggestion-title{font-weight:600;font-size:1.05rem;color:var(--dark)}
        .suggestion-desc{font-size:0.9rem;color:var(--text);margin:4px 0}
        .suggestion-location{font-size:0.85rem;color:#64748b;display:flex;gap:5px;align-items:center}
        .suggestion-right{color:var(--primary);font-size:1.4rem}
        .suggestion-item:hover .suggestion-right{transform:translateX(4px)}
        .no-results{padding:1.5rem;text-align:center;color:#94a3b8;font-style:italic}
        .btn-group{display:flex;gap:1rem;justify-content:center;margin-top:2rem;flex-wrap:wrap}
        .btn-custom{padding:0.8rem 2rem;border-radius:0.75rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:0.5rem;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all .3s}
        .btn-login{background:#2563eb;color:white}
        .btn-register{background:white;color:#2563eb;border:2px solid #2563eb}
        .btn-register:hover,.btn-login:hover{transform:translateY(-2px)}
    </style>
</head>
<body>
<div class="hero">
    <h1 class="logo">Soutra+</h1>
    <p class="tagline">Trouvez votre hôtel idéal en Côte d'Ivoire</p>
    
    <div class="search-container">
        <div class="search-box">
            <input type="text" id="search-input" placeholder="Nom d'hôtel, ville..." autocomplete="off">
            <button type="button" class="search-btn">Rechercher <i class="fas fa-search"></i></button>
        </div>
        <div id="suggestions" class="suggestions"></div>
    </div>

    <div class="btn-group">
        <a href="http://localhost/soutra/utilisateur/connexion" class="btn-custom btn-login">Connexion</a>
        <a href="http://localhost/soutra/utilisateur/inscription" class="btn-custom btn-register">Inscription</a>
    </div>
</div>

<script>
// CHAMP DE RECHERCHE AVEC AJAX 100% FIXÉ
const input = document.getElementById('search-input');
const box = document.getElementById('suggestions');

input.addEventListener('input', function() {
    const q = this.value.trim();
    box.innerHTML = '';
    box.classList.remove('show');
    if (q.length === 0) return;

    // 🔥 CORRECTION : URL AJAX FIXÉE POUR APPELER index.php
    const url = "index.php?q=" + encodeURIComponent(q) + "&t=" + Date.now();

    fetch(url, { cache: "no-store" })
        .then(r => r.json())
        .then(data => {
            if (data && data.length > 0) {
                data.forEach(h => {
                    const item = document.createElement('div');
                    item.className = 'suggestion-item';
                    const desc = h.ville === 'Abidjan' ? 'Hôtel de luxe • Disponible 24h/24' : 'Excellent établissement';
                    item.innerHTML = `
                        <div>
                            <div class="suggestion-title">${h.nom_hotel}</div>
                            <div class="suggestion-desc">${desc}</div>
                            <div class="suggestion-location"><i class="fas fa-map-marker-alt"></i> ${h.ville || 'Côte d\'Ivoire'}</div>
                        </div>
                        <div class="suggestion-right"><i class="fas fa-chevron-right"></i></div>
                    `;
                    item.onclick = () => location.href = `views/hotels/detail.php?id=${h.code_hotel}`;
                    box.appendChild(item);
                });
                box.classList.add('show');
            } else {
                box.innerHTML = '<div class="no-results">Aucun hôtel trouvé</div>';
                box.classList.add('show');
            }
        })
        .catch(() => {
            box.innerHTML = '<div class="no-results">Erreur de connexion</div>';
            box.classList.add('show');
        });
});

// Bouton + Enter
document.querySelector('.search-btn').onclick = () => {
    const first = box.querySelector('.suggestion-item');
    if (first) first.click();
    else if (input.value.trim()) location.href = `views/hotels/search.php?q=${encodeURIComponent(input.value.trim())}`;
};

input.addEventListener('keydown', e => { 
    if (e.key === 'Enter') document.querySelector('.search-btn').click(); 
});

// Fermer au clic extérieur
document.addEventListener('click', e => {
    if (!e.target.closest('.search-container')) box.classList.remove('show');
});
</script>
</body>
</html>
