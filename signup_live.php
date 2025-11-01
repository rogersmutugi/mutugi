<?php
require 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = "Name, email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "An account with that email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
            $ins->execute([$name, $email, $phone, $hash]);
            header('Location: dashboard.php');
            exit;
        }
    }
}
$pricesStmt = $pdo->query("SELECT product, price_per_liter, currency, effective_from FROM fuel_prices ORDER BY fetched_at DESC");
$prices = $pricesStmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Signup Live — Road Assist</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="RoadSide-Assistance-master/css/style.css" />
  <style>
    /* small adjustments to integrate map into existing theme */
    #signup-live-wrapper { max-width:1100px; margin:20px auto; padding:16px; }
    .box { padding:12px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); background:rgba(255,255,255,0.92); margin-bottom:16px; }
    #map { height:480px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.12); }
    @media(max-width:780px) {
      #map { height:320px; }
    }
  </style>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<div id="signup-live-wrapper">
  <h1>Sign up — Live</h1>
  <?php if (!empty($errors)): ?>
    <div class="box" style="background:#ffecec;border-color:#f2b7b7;"><ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul></div>
  <?php endif; ?>
  <div class="box">
    <form method="post" action="signup_live.php">
      <label>Name<br><input name="name" type="text" required></label><br>
      <label>Email<br><input name="email" type="email" required></label><br>
      <label>Phone<br><input name="phone" type="text"></label><br>
      <label>Password<br><input name="password" type="password" required></label><br>
      <button type="submit">Sign up</button>
    </form>
  </div>

  <div class="box">
    <h2>Latest national pump prices (official)</h2>
    <?php if (count($prices)): ?>
      <ul>
        <?php foreach($prices as $p): ?>
          <li><?=htmlspecialchars($p['product'])?> — <?=number_format($p['price_per_liter'],2)?> <?=htmlspecialchars($p['currency'])?> <?php if ($p['effective_from']): ?>(effective <?=htmlspecialchars($p['effective_from'])?>)<?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p>No prices available. Run <code>php load_fuel_prices.php</code> to fetch latest prices from EPRA.</p>
    <?php endif; ?>
  </div>

  <div class="box">
    <h2>Petrol stations (Kenya)</h2>
    <div id="map"></div>
  </div>
</div>

<script>
  var map = L.map('map').setView([0.0236, 37.9062], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);
  fetch('stations_json.php').then(r=>r.json()).then(data=>{
    data.forEach(function(s){
      if(!s.lat||!s.lon) return;
      L.marker([parseFloat(s.lat),parseFloat(s.lon)]).addTo(map).bindPopup((s.name||'') + '<br/>' + (s.address||''));
    });
  }).catch(function(e){ console.error('stations_json error',e); });
</script>
</body>
</html>
