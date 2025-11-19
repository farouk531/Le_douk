<?php
session_start();
require_once 'database/database.php';

// === RECHERCHE PRÉDICTIVE ===
if (isset($_GET['q'])) {
    $q = '%' . trim($_GET['q']) . '%';
    
    try {
        $stmt = $pdo->prepare("
            SELECT nom_hotel, ville, code_hotel
            FROM hotels
            WHERE nom_hotel LIKE ? OR ville LIKE ?
            ORDER BY nom_hotel
            LIMIT 8
        ");
        $stmt->execute([$q, $q]);
        $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($hotels);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur']);
    }
    exit;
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
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #e2e8f0;
            --text: #64748b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
        .hero { text-align: center; max-width: 800px; width: 100%; animation: fadeIn 1s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .logo {
            font-size: 4.5rem; font-weight: 700; color: var(--dark); margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
        }
        .tagline { font-size: 1.4rem; color: var(--text); margin-bottom: 2.5rem; font-weight: 500; }
        .search-container { max-width: 650px; width: 100%; margin: 0 auto 2rem; position: relative; }
        .search-box {
            display: flex; align-items: center; background: white; border: 2px solid var(--gray);
            border-radius: 1.5rem; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .search-box:focus-within {
            border-color: var(--primary); box-shadow: 0 20px 50px rgba(37,99,235,0.15); transform: translateY(-4px);
        }
        #search-input {
            flex: 1; height: 64px; padding: 0 1.5rem 0 4rem; font-size: 1.15rem;
            border: none; outline: none; color: var(--dark);
        }
        #search-input::placeholder { color: #94a3b8; }
        .search-icon { position: absolute; left: 1.5rem; top: 50%; transform: translateY(-50%); color: var(--primary); font-size: 1.4rem; }
        .search-btn {
            height: 64px; width: 64px; background: var(--primary); color: white; border: none;
            font-size: 1.3rem; cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: all 0.3s ease;
        }
        .search-btn:hover { background: var(--primary-light); transform: scale(1.05); }
        .suggestions {
            position: absolute; top: 100%; left: 0; right: 0; background: white;
            border-radius: 0 0 1.5rem 1.5rem; max-height: 320px; overflow-y: auto;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); z-index: 1000; display: none;
            margin-top: -10px; padding: 0.5rem 0; opacity: 0; transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        .suggestions.show { display: block; opacity: 1; transform: translateY(0); }
        .suggestion-item {
            padding: 1rem 1.5rem; color: var(--dark); cursor: pointer;
            display: flex; align-items: center; gap: 1rem; transition: all 0.25s ease;
        }
        .suggestion-item:hover { background: #f0f9ff; color: var(--primary); padding-left: 2rem; }
        .suggestion-item i { color: var(--primary); font-size: 1.2rem; width: 24px; text-align: center; }
        .suggestion-name { font-weight: 600; font-size: 1.05rem; }
        .suggestion-city { font-size: 0.9rem; color: #64748b; }
        .no-results { padding: 1.5rem; text-align: center; color: #94a3b8; font-style: italic; }
        .btn-group { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        .btn-custom {
            padding: 0.9rem 2.2rem; border-radius: 1.5rem; font-weight: 600; text-decoration: none;
            font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem;
            transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .btn-login { background: var(--primary); color: white; }
        .btn-login:hover { background: var(--primary-light); transform: translateY(-3px); box-shadow: 0 12px 25px rgba(37,99,235,0.25); }
        .btn-register { background: white; color: var(--primary); border: 2px solid var(--primary); }
        .btn-register:hover { background: var(--primary); color: white; transform: translateY(-3px); }
        .footer-links { margin-top: 3rem; font-size: 0.9rem; color: var(--text); }
        .footer-links a { color: var(--primary); text-decoration: none; margin: 0 1rem; font-weight: 500; }
        .footer-links a:hover { text-decoration: underline; }
        @media (max-width: 768px) {
            .logo { font-size: 3.2rem; } .tagline { font-size: 1.2rem; }
            #search-input { height: 58px; font-size: 1rem; } .search-btn { height: 58px; width: 58px; }
            .btn-group { flex-direction: column; align-items: center; }
            .btn-custom { width: 100%; max-width: 300px; justify-content: center; }
        }
        @media (max-width: 480px) { .search-container { max-width: 100%; } .logo { font-size: 2.8rem; } }
    </style>
</head>
<body>
<div class="hero">
    <h1 class="logo">Soutra+</h1>
    <p class="tagline">Trouvez votre hôtel idéal en Côte d'Ivoire</p>
    <div class="search-container">
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="search-input" placeholder="Nom d'hôtel, ville..." autocomplete="off">
            <button type="button" class="search-btn" id="search-btn">
                <i class="fas fa-arrow-right"></i>
            </button>
            <div id="suggestions" class="suggestions"></div>
        </div>
    </div>
    <div class="btn-group">
        <a href="http://localhost/soutra/utilisateur/connexion" class="btn-custom btn-login">
            <i class="fas fa-sign-in-alt"></i> Connexion
        </a>
        <a href="http://localhost/soutra/utilisateur/inscription" class="btn-custom btn-register">
            <i class="fas fa-user-plus"></i> Inscription
        </a>
    </div>
    <div class="footer-links">
        <a href="#">À propos</a>
        <a href="#">Confidentialité</a>
        <a href="#">Conditions</a>
        <a href="#">Support</a>
    </div>
</div>

<script>
    const searchInput = document.getElementById('search-input');
    const suggestionsBox = document.getElementById('suggestions');
    const searchBtn = document.getElementById('search-btn');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(debounceTimer);

        if (query.length === 0) {
            suggestionsBox.classList.remove('show');
            return;
        }

        debounceTimer = setTimeout(() => {
            const url = new URL(window.location.href);
            url.searchParams.set('q', query);
            url.searchParams.set('t', Date.now());

            fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(data => {
                suggestionsBox.innerHTML = '';
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(hotel => {
                        const item = document.createElement('div');
                        item.className = 'suggestion-item';
                        item.innerHTML = `
                            <i class="fas fa-hotel"></i>
                            <div>
                                <div class="suggestion-name">${hotel.nom_hotel}</div>
                                <div class="suggestion-city"><i class="fas fa-map-marker-alt"></i> ${hotel.ville}</div>
                            </div>
                        `;
                        item.onclick = () => {
                            window.location.href = `views/hotels/detail.php?id=${hotel.code_hotel}`;
                        };
                        suggestionsBox.appendChild(item);
                    });
                    suggestionsBox.classList.add('show');
                } else {
                    suggestionsBox.innerHTML = '<div class="no-results">Aucun hôtel trouvé</div>';
                    suggestionsBox.classList.add('show');
                }
            })
            .catch(err => {
                console.error('Erreur AJAX:', err);
                suggestionsBox.innerHTML = '<div class="no-results">Erreur de connexion</div>';
                suggestionsBox.classList.add('show');
            });
        }, 200);
    });

    searchBtn.addEventListener('click', () => {
        const query = searchInput.value.trim();
        if (query) Chaos {
            const first = suggestionsBox.querySelector('.suggestion-item');
            if (first) first.click();
            else window.location.href = `views/hotels/search.php?q=${encodeURIComponent(query)}`;
        }
    });

    searchInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') searchBtn.click();
    });

    document.addEventListener('click', e => {
        if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target) && e.target !== searchBtn) {
            suggestionsBox.classList.remove('show');
        }
    });
</script>
</body>
</html> 







<script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>