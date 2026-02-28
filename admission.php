<?php
include 'db/connection.php';

// Function to generate unique Player ID
function generatePlayerID($conn) {
    $prefix = "HS"; // Hindavi Sports
    $query = "SELECT player_id FROM students ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_id = substr($row['player_id'], 2);
        $new_id = $prefix . str_pad($last_id + 1, 3, "0", STR_PAD_LEFT);
    } else {
        $new_id = $prefix . "001";
    }
    return $new_id;
}

$message = "";
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $sport = $_POST['sport'];
    $batch = $_POST['batch'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $join_date = date('Y-m-d');
    $fees_paid = $_POST['fees_paid'];
    $fees_pending = $_POST['fees_pending'];

    $player_id = generatePlayerID($conn);

    $stmt = $conn->prepare("INSERT INTO students (player_id,name,age,gender,sport,batch,phone,email,address,join_date,fees_paid,fees_pending) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("siissssssidd",$player_id,$name,$age,$gender,$sport,$batch,$phone,$email,$address,$join_date,$fees_paid,$fees_pending);

    if($stmt->execute()){
        $message = "Student Registered Successfully! Player ID: $player_id";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admission Form - Hindavi Sports Academy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Hindavi Sports Academy - Admission</h1>
</header>

<section class="admission-form">
    <h2>Admission Form</h2>
    <?php if($message != ""){ echo "<p style='color:green; font-weight:bold;'>$message</p>"; } ?>
    <form method="post" action="">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Age:</label>
        <input type="number" name="age" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label>Sport:</label>
        <select name="sport" required>
            <option value="">Select Sport</option>
            <option value="Pencak Silat">Pencak Silat</option>
            <option value="Taekwondo">Taekwondo</option>
            <option value="Wushu">Wushu</option>
            <option value="Kickboxing">Kickboxing</option>
            <option value="Cricket">Cricket</option>
        </select>

        <label>Batch:</label>
        <select name="batch" required>
            <option value="">Select Batch</option>
            <option value="Morning">Morning</option>
            <option value="Evening">Evening</option>
            <option value="Advanced">Advanced</option>
        </select>

        <label>Phone:</label>
        <input type="text" name="phone" required>

        <label>Email:</label>
        <input type="email" name="email">

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <label>Fees Paid:</label>
        <input type="number" name="fees_paid" step="0.01" required>

        <label>Fees Pending:</label>
        <input type="number" name="fees_pending" step="0.01" required>

        <input type="submit" name="submit" value="Register">
    </form>
</section>
</body>
</html>