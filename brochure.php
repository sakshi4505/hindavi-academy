<?php
include 'db/connection.php';

$brochure = $conn->query("SELECT * FROM brochure ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Download Brochure</title>
</head>
<body>

<h2>Download Brochure</h2>

<?php while($b = $brochure->fetch_assoc()){ ?>
<p>
<?= $b['title']; ?>
<a href="uploads/brochure/<?= $b['file']; ?>" download>Download</a>
</p>
<?php } ?>

</body>
</html>