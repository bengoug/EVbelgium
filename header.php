<?php
if (!isset($pageMeta)) {
    $pageMeta = [
        'title' => 'EV Belgique',
        'description' => 'Comparateur de voitures électriques en Belgique.',
        'canonical' => 'https://ev-belgique.be/',
        'lang' => 'fr',
        'og_image' => 'https://images.pexels.com/photos/9800007/pexels-photo-9800007.jpeg'
    ];
}
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($pageMeta['lang']); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageMeta['title']); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageMeta['description']); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($pageMeta['canonical']); ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageMeta['title']); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageMeta['description']); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($pageMeta['og_image']); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($pageMeta['title']); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($pageMeta['description']); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($pageMeta['og_image']); ?>">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='30' fill='%231B4FDC'/%3E%3Cpath d='M28 12l-4 22h12l-2 18 10-26H32l4-14z' fill='%2300C896'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="/">EV Belgique</a>
    <nav class="nav">
      <a href="/fr/">FR</a>
      <a href="/en/">EN</a>
      <a href="/nl/">NL</a>
    </nav>
  </div>
</header>