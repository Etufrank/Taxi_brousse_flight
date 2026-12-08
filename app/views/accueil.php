<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Lalana Be</title>
    <link rel="stylesheet" href="/css/accueil.css">
</head>
<body>
    <div class="shell">
        <!-- Barre de navigation supérieure -->
        <header class="topbar">
            <a href="/" class="brand">
                <span class="brand-star">&#10022;</span>
                <span>LALANA BE</span>
            </a>

            <nav class="nav-links" aria-label="Navigation principale">
                <a href="#trajets" class="active">Trajets</a>
                <a href="#flotte">Flotte</a>
                <a href="#tarifs">Tarifs</a>
                <a href="#cooperative">Coopérative</a>
            </nav>

            <div class="topbar-right">
                <form class="search-pill" action="/trajets" method="get">
                    <span class="search-icon" aria-hidden="true">&#9906;</span>
                    <input type="text" name="q" placeholder="Antananarivo, Mahajanga..." aria-label="Rechercher un trajet">
                </form>

                <a href="/login" class="user-pill" title="Espace membre">
                    <span class="avatar">LB</span>
                </a>
            </div>
        </header>

        <!-- Section Hero avec encoche supérieure droite façon tableau de bord -->
        <section class="hero-wrapper" id="trajets">
            <div class="route-tabs" role="tablist" aria-label="Axes nationaux">
                <a href="#rn7" class="tab-pill active">Axe RN7</a>
                <a href="#rn2" class="tab-pill">Axe RN2</a>
                <a href="#rn4" class="tab-pill">Axe RN4</a>
            </div>

            <div class="hero-card">
                <div class="hero-content">
                    <h1>VOTRE TRAJET,<br>VOTRE RYTHME.</h1>
                    <p class="hero-desc">
                        Réservez votre place en taxi-brousse à travers toute l'île.
                        Départs ponctuels, sièges numérotés et suivi en direct.
                    </p>
                    <div class="hero-cta">
                        <a href="/register" class="btn-white">
                            <span>Réserver un siège</span>
                            <span class="play-arrow">&#9656;</span>
                        </a>
                        <a href="/login" class="btn-glass">Se connecter</a>
                    </div>
                </div>

                <!-- Encart flottant en bas à droite (inspiré du widget caméra) -->
                <a href="/login" class="live-departure">
                    <div class="live-thumb">
                        <span class="live-dot"></span>
                        <span class="live-code">RN7</span>
                    </div>
                    <div class="live-info">
                        <span class="live-label">Prochain départ · Gare Maki</span>
                        <strong>Tana &rarr; Fianarantsoa</strong>
                        <small>Départ 18:30 &middot; 3 places libres</small>
                    </div>
                    <span class="live-arrow" aria-hidden="true">&#8250;</span>
                </a>
            </div>
        </section>

        <!-- Grille Bento inférieure (3 cartes) -->
        <section class="bento-grid" id="flotte">
            <!-- Carte 1 : Réservation rapide / sécurité -->
            <article class="bento-card card-wide">
                <div class="card-visual-badge">
                    <div class="ticket-preview">
                        <span class="ticket-tag">E-BILLET</span>
                        <strong>#LB-402</strong>
                        <small>Siège 04 &middot; Fenêtre</small>
                    </div>
                </div>

                <div class="card-body">
                    <h2>Billet numérique<br><span>sans file d'attente</span></h2>
                    <p>Présentez simplement votre code d'embarquement au guichet avant le départ.</p>

                    <div class="pill-switch">
                        <span class="dot-btn">&#128274;</span>
                        <span class="chevrons">&rsaquo;&rsaquo;&rsaquo;</span>
                        <span class="dot-btn active">&#10003;</span>
                    </div>
                </div>
            </article>

            <!-- Carte 2 : Statistique clé (75% / 94%) -->
            <article class="bento-card card-stat" id="tarifs">
                <div class="stat-top">
                    <span class="stat-number">94%</span>
                    <a href="/register" class="circle-action" aria-label="Voir les horaires">&#8599;</a>
                </div>
                <p class="stat-caption">
                    De départs à l'heure enregistrés sur nos lignes nationales ce mois-ci.
                </p>

                <div class="fleet-bars" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </article>

            <!-- Carte 3 : Aperçu flotte & confort -->
            <article class="bento-card card-preview" id="cooperative">
                <div class="hotspot h1" title="Climatisation & ventilation"></div>
                <div class="hotspot h2" title="Sièges inclinables 16 places"></div>
                <div class="hotspot h3" title="Bagages sécurisés sur galerie"></div>

                <div class="preview-overlay">
                    <div>
                        <small>Classe VIP &amp; Standard</small>
                        <h3>Sprinter &amp; Crafter</h3>
                    </div>
                    <a href="/login" class="btn-white-sm">Explorer</a>
                </div>
            </article>
        </section>
    </div>
</body>
</html>