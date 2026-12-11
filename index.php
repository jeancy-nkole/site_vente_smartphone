<?php
include 'header.php';
?>

<link rel="stylesheet" href="index.css">
<!-- Nouvelle section hero avec design différent -->
<section class="nouvelle-hero">
    <div class="hero-contenu">
        <div class="hero-texte">
            <h1>N'kôlé <span>Shop</span></h1>
            <p class="slogan">L'excellence en matière de smartphones à Kikwit</p>
            <p class="description">Voir notre collection exclusive de smartphones des plus grandes marques, alliant performance, design et innovation</p>
            <div class="hero-boutons">
                <a href="articles.php" class="bouton-principal">Explorer la collection</a>
                <a href="commande.php" class="bouton-secondaire">Commander maintenant</a>
            </div>
        </div>
        <div class="hero-visuel">
            <div class="phone-showcase">
                <div class="phone-item phone-1">
                    <i class="fab fa-apple"></i>
                </div>
                <div class="phone-item phone-2">
                    <i class="fab fa-android"></i>
                </div>
                <div class="phone-item phone-3">
                    <i class="fas fa-mobile-alt"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section marques revisitées -->
<section class="section-marques-revise">
    <div class="conteneur">
        <div class="titre-section">
            <h2>Nos Marques Partenaires</h2>
            <p>Découvrez les plus grandes marques de smartphones que nous proposons</p>
        </div>
        <div class="marques-grid">
            <div class="marque-card" data-marque="iPhone">
                <div class="marque-icon">
                    <i class="fab fa-apple"></i>
                </div>
                <h3>iPhone</h3>
                <p>Innovation et élégance</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
            <div class="marque-card" data-marque="Samsung">
                <div class="marque-icon">
                    <i class="fab fa-android"></i>
                </div>
                <h3>Samsung</h3>
                <p>Technologie avancée</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
            <div class="marque-card" data-marque="Huawei">
                <div class="marque-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Huawei</h3>
                <p>Photographie exceptionnelle</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
            <div class="marque-card" data-marque="Tecno">
                <div class="marque-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Tecno</h3>
                <p>Performance accessible</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
            <div class="marque-card" data-marque="Itel">
                <div class="marque-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Itel</h3>
                <p>Autonomie prolongée</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
            <div class="marque-card" data-marque="Infinix">
                <div class="marque-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Infinix</h3>
                <p>Design moderne</p>
                <div class="marque-overlay">
                    <span>Voir les modèles</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section avantages modernisée -->
<section class="section-avantages-modernes">
    <div class="conteneur">
        <div class="titre-section">
            <h2>Pourquoi Nous Choisir ?</h2>
            <p>Les avantages qui font la différence</p>
        </div>
        <div class="avantages-grid">
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Qualité Garantie</h3>
                </div>
                <p>Tous nos smartphones sont testés et bénéficient d'une garantie de 3 mois pour votre tranquillité d'esprit.</p>
            </div>
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3>Livraison Express</h3>
                </div>
                <p>Recevez votre commande en moins de 24h dans tout Kikwit. Service de livraison rapide et fiable à seulement 1000 Fc.</p>
            </div>
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Support 24/7</h3>
                </div>
                <p>Notre équipe est disponible 7j/7 pour répondre à vos questions et vous accompagner après l'achat.</p>
            </div>
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>Paiement Sécurisé</h3>
                </div>
                <p>Transactions 100% sécurisées. Votre sécurité est notre priorité absolue.</p>
            </div>
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Meilleurs Prix</h3>
                </div>
                <p>Des prix compétitifs et des offres régulières pour vous offrir le meilleur rapport qualité-prix.</p>
            </div>
            <div class="avantage-card">
                <div class="avantage-header">
                    <div class="avantage-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Sécurité</h3>
                </div>
                <p>Produits authentiques et originaux. Zéro contrefaçon, seulement des produits de qualité.</p>
            </div>
        </div>
    </div>
</section>

<script>
// Animation des cartes de marques
document.addEventListener('DOMContentLoaded', function() {
    const marqueCards = document.querySelectorAll('.marque-card');
    marqueCards.forEach(card => {
        card.addEventListener('click', function() {
            const marque = this.getAttribute('data-marque');
            window.location.href = `articles.php#${marque}`;
        });
    });
});
</script>

<?php
include 'footer.php';
?>