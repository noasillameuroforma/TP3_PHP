<?php
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TP3 — Agence de voyages (Destinations OK)</title>
  <style>body{font-family:system-ui,Arial;margin:2rem} a{display:block;margin:.25rem 0}</style>
</head>
<body>
  <h1>TP3 — Agence de voyages</h1>
  <p><strong>Destinations</strong> : endpoints <em>fonctionnels</em>. Les autres entités restent à faire (renvoient 501).</p>
  <h2>Destinations</h2>
  <a href="/api/destinations">GET /api/destinations</a>
  <a href="/api/destinations/show.php?id=1">GET /api/destinations/show.php?id=1</a>
  <a href="/api/destinations/create.php">POST /api/destinations/create.php</a>
  <a href="/api/destinations/update.php?id=1">PUT /api/destinations/update.php?id=1</a>
  <a href="/api/destinations/delete.php?id=1">DELETE /api/destinations/delete.php?id=1</a>

  <h2>À faire</h2>
  <a href="/api/packages">/api/packages</a>
  <a href="/api/customers">/api/customers</a>
  <a href="/api/bookings">/api/bookings</a>
  <a href="/api/payments">/api/payments</a>
  <a href="/api/reviews">/api/reviews</a>

  <h2>Migration</h2>
  <a href="/migrate.php">/migrate.php</a>
</body>
</html>
