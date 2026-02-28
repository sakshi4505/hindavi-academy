<?php
include 'db/connection.php';

$message = "";

// Form submission
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $sport = $_POST['sport'];
    $trial_date = $_POST['trial_date'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO trial_booking (name,age,sport,trial_date,phone) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sisss",$name,$age,$sport,$trial_date,$phone);

    if($stmt->execute()){
        $message = "Trial Booked Successfully! Admin will confirm your slot.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trial Booking - Hindavi Sports Academy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Book Free Trial - Hindavi Sports Academy</h1>
</header>

<section class="trial-form">
    <h2>Trial Booking Form</h2>
    <?php if($message != ""){ echo "<p style='color:green; font-weight:bold;'>$message</p>"; } ?>
    <form method="post" action="">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Age:</label>
        <input type="number" name="age" required>

        <label>Sport:</label>
        <select name="sport" required>
            <option value="">Select Sport</option>
            <option value="Pencak Silat">Pencak Silat</option>
            <option value="Taekwondo">Taekwondo</option>
            <option value="Wushu">Wushu</option>
            <option value="Kickboxing">Kickboxing</option>
            <option value="Cricket">Cricket</option>
        </select>

        <label>Preferred Trial Date:</label>
        <input type="date" name="trial_date" required>

        <label>Phone:</label>
        <input type="text" name="phone" required>

        <input type="submit" name="submit" value="Book Trial">
    </form>
</section>
</body>
</html>