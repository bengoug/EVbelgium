<?php
$pageMeta = [
 'title'=>'Comparateur Voitures Électriques Belgique | FR EN NL',
 'description'=>'Comparez les voitures électriques en Belgique selon le prix, l’autonomie, la recharge et les caractéristiques techniques.',
 'canonical'=>'https://comparateurev.com/index.php',
 'lang'=>'fr',
 'og_image'=>'https://images.pexels.com/photos/110844/pexels-photo-110844.jpeg'
];
include 'header.php';
?>
<main>
<section class="hero reveal-on-scroll">
  <div class="container">
    <h1>Comparez les voitures électriques en Belgique selon le prix, l’autonomie, la recharge et les caractéristiques techniques.</h1>
    <p>Choisissez votre langue pour accéder au comparateur complet, aux fiches véhicules et aux guides pédagogiques.</p>
    <div class="lang-grid">
      <a class="lang-card" href="/fr/index.php"><strong>Français</strong></a>
      <a class="lang-card" href="/en/index.php"><strong>English</strong></a>
      <a class="lang-card" href="/nl/index.php"><strong>Nederlands</strong></a>
    </div>
  </div>
</section>
</main>
<?php include 'footer.php'; ?>