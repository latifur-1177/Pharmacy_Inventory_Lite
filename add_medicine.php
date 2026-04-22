<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $stock = $_POST['stock'];
    $expiry = $_POST['expiry'];

    $sql = "INSERT INTO medicines (name, category, stock_quantity, expiry_date) VALUES ('$name', '$cat', '$stock', '$expiry')";
    
    if ($conn->query($sql)) {
        // Data save holei abar index page-e niye jabe
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>