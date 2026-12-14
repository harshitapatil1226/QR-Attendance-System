
<?php
$servername = "sql213.infinityfree.com";
$username = "if0_43697643";
$password = "harshu26ashu12";
$dbname = "if0_43697643_qr_attendance_db";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed.");
}
?>
