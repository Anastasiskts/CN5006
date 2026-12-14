<?php
require_once("../database_php/authorize.php");
Authorize::requireRole(1, "../login.php");   // για μέλη
$base = "../";                                 
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Κατάλογος βιβλίων | ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include("../database_php/user_nav.php"); ?>

    <section>
        <h1>Κατάλογος βιβλίων</h1>
        <p>Απο εδώ θα βλέπετε τα διαθέσιμα βιβλία και τις κατηγορίες τους. Η λειτουργία θα ολοκληρωθεί σύντομα!</p>
        <a href="../dashboard.php">← Επιστροφή στην αρχική</a>
    </section>

    <script src="../js/main.js"></script>
</body>
</html>
