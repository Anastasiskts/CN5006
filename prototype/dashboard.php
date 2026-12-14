<?php
require_once("database_php/authorize.php");
Authorize::requireLogin();   
$base = "";                  
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("database_php/user_nav.php"); ?>

    <section>
        <h1>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
        <p>Ρόλος: <?php echo $_SESSION["role_id"] == 1 ? "Μέλος" : "Βιβλιοθηκονόμος"; ?></p>
        <p>.Δείτε τις νέες προσθήκες της δημοτικής βιβλιοθήκης Πειραιά σύντομα!</p>
    </section>

    <script src="js/main.js"></script>
</body>
</html>
