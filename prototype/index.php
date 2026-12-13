<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="css/style.css">
 </head>
<body>

    
        
        <nav class="navigation">
            <a href="index.php" class="Header_image">
            <img src="pictures/books.png" alt="Λογότυπο σελίδας" class="nav_pic">
            <span>Βιβλιοθήκη Πειραιά</span>
            </a>

            <button class="phone_menu" id="phone_menu" aria-expanded="false" aria-controls="nav_links" aria-label="Μενού">☰</button>

            <div class="menu_links" id="menu_links">
                <a href="#about1">Σχετικά</a>
                <a href="#books">Βιβλία</a>
                <div class="d_menu">
                    <button class="drop_button" id="member_button" aria-expanded="false" aria-controls="member_menu">Είσαι μέλος; ⇩</button>
                        <div class="dropdown_menu" id="member_menu">
                            <a href="login.php">Σύνδεση</a>
                            <a href="register.php">Εγγραφή</a>
                        </div>
                </div>
            </div>
        </nav>
    </header>

    <section class="welcome">
        <h1> Καλώς ήρθες στη Δημοτική Βιβλιοθήκη του Πειραιά!</h1>
        <p>Η Δημοτική Βιβλιοθήκη του Πειραιά είναι ένας χώρος που προσφέρει πρόσβαση σε βιβλία, 
           περιοδικά και άλλες πηγές γνώσης για όλους τους πολίτες. Εδώ μπορείτε να βρείτε
           πληροφορίες για τις υπηρεσίες μας, να ανακαλύψετε νέα βιβλία και να συμμετάσχετε σε
           εκδηλώσεις και δραστηριότητες.
        </p>
           
    </section>

    <section id="about" class="about">
        <h2>Σχετικά με εμάς</h2>
        <p>Η Δημοτική Βιβλιοθήκη του Πειραιά ιδρύθηκε το 1950 και από τότε έχει εξελιχθεί σε έναν
           σημαντικό πολιτιστικό και εκπαιδευτικό πόλο για την πόλη. Η βιβλιοθήκη διαθέτει μια
           ευρεία συλλογή βιβλίων, περιοδικών και ψηφιακών πηγών, καθώς και χώρους για μελέτη και
           έρευνα.</p><br>
            <ul>
            <li>Δευτέρα, Τρίτη, Τετάρτη & Παρασκευή: 08:30 – 14:30</li>
            <li>Πέμπτη: 11:00 – 19:00</li>
            <li>Σάββατο & Κυριακή: Κλειστά</li>
            </ul><br><br>
            <img src="pictures/library.png" alt="βιβλιοθηκη" class="library_img">
        
    </section>
<br>
    <section id="location" class="location">
        <h2>Θα μας βρείτε</h2>
        <p>Κολοκοτρώνη 110, Πλατεία Τερψιθέας, Πειραιάς</p>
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
