<?php
include 'db/connection.php';

// Upcoming
$upcoming = $conn->query("SELECT * FROM tournaments WHERE start_date >= CURDATE() ORDER BY start_date ASC");

// Past
$past = $conn->query("SELECT * FROM tournaments WHERE start_date < CURDATE() ORDER BY start_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tournaments - Hindavi Sports Academy</title>
<style>
body{font-family:Arial;}
.container{max-width:1100px;margin:auto;}
.card{border:1px solid #ccc;padding:15px;margin:15px 0;border-radius:10px;}
h2{background:#0077b6;color:white;padding:10px;border-radius:6px;}
</style>
</head>
<body>

<div class="container">

<h1>Academy Tournaments</h1>

<h2>Upcoming Tournaments</h2>

<?php while($u = $upcoming->fetch_assoc()){ ?>
<div class="card">
<h3><?= $u['name']; ?></h3>
<p><b>Sport:</b> <?= $u['sport']; ?></p>
<p><b>Location:</b> <?= $u['location']; ?></p>
<p><b>Start:</b> <?= $u['start_date']; ?></p>
<p><b>End:</b> <?= $u['end_date']; ?></p>
<p><b>Description:</b> <?= $u['description']; ?></p>
</div>
<?php } ?>

<h2>Past Tournaments</h2>

<?php while($p = $past->fetch_assoc()){ ?>
<div class="card">
<h3><?= $p['name']; ?></h3>
<p><b>Sport:</b> <?= $p['sport']; ?></p>
<p><b>Location:</b> <?= $p['location']; ?></p>
<p><b>Start:</b> <?= $p['start_date']; ?></p>
<p><b>End:</b> <?= $p['end_date']; ?></p>
<p><b>Result:</b> <?= $p['result']; ?></p>
<p><b>Description:</b> <?= $p['description']; ?></p>
</div>
<?php } ?>

</div>

</body>
</html>