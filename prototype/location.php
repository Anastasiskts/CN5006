<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Βρείτε μας | ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("database_php/public_nav.php"); ?>

    <section class="location">
        <h1>Βρείτε μας</h1>
        <p><strong>Διεύθυνση:</strong> Γωνία Ε. Βενιζέλου &amp; Κολοκοτρώνη, Πειραιάς</p>

        <h2>Ωράριο λειτουργίας</h2>
        <ul>
            <li>Δευτέρα, Τρίτη, Τετάρτη &amp; Παρασκευή: 08:30 – 14:30</li>
            <li>Πέμπτη: 11:00 – 19:00</li>
            <li>Σάββατο &amp; Κυριακή: Κλειστά</li>
        </ul>

        <div id="map"></div>
    </section>

    <footer class="library_footer">
        <p>© 2026 Δημοτική Βιβλιοθήκη Πειραιά. Όλα τα δικαιώματα διατηρούνται.</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="js/map.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
