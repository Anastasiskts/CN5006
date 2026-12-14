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

    
        
        <?php include("database_php/public_nav.php"); ?>

    <section class="welcome">
        <h1> Καλωσόρισες στη Δημοτική Βιβλιοθήκη του Πειραιά!</h1>
        <p>Η Δημοτική Βιβλιοθήκη του Πειραιά είναι ένας χώρος που προσφέρει πρόσβαση σε πληθώρα βιβλίων, 
           περιοδικά και πολλες άλλες πηγές γνώσης για όλους τους μικρούς και μεγάλους πολίτες. Εδώ μπορείτε να βρείτε
           πληροφορίες για τις υπηρεσίες μας, να ανακαλύψετε νέα βιβλία και να συμμετάσχετε σε
           εκδηλώσεις και δραστηριότητες της βιβλιοθήκης μας.
        </p>
           
    </section>

   


    <section class="services">
        <h2>Οι υπηρεσίες μας</h2>

        <div class="services_layout">
        <div class="service_cards">
            <div class="service_card">
                <h3>Αναγνωστήριο</h3>
                <p>Στον 3ο όροφο, με περίπου 35 θέσεις. Εδώ μελετάτε υλικό που δεν δανείζεται: λεξικά,
                   εγκυκλοπαίδειες, περιοδικά από τον 19ο αιώνα, χειρόγραφα, ΦΕΚ και παλιές εφημερίδες.
                   Για την είσοδο χρειάζεται ταυτότητα.</p>
            </div>
            <div class="service_card">
                <h3>Δανειστικό τμήμα</h3>
                <p>Στον 2ο όροφο, με περίπου 18.000 τίτλους. Με την εγγραφή σας ως μέλος μπορείτε να
                   δανειστείτε έως 3 βιβλία για 14 ημέρες, με δυνατότητα ανανέωσης.</p>
            </div>
            <div class="service_card">
                <h3>Παιδική συλλογή</h3>
                <p>Παραμύθια, λογοτεχνία για παιδιά και εφήβους και βιβλία γνώσεων, για μελέτη στον χώρο
                   ή για δανεισμό.</p>
            </div>
            <div class="service_card">
                <h3>Βιβλιοστάσιο</h3>
                <p>Εκεί φυλάσσεται η συλλογή. Το κοινό δεν έχει ελεύθερη πρόσβαση· το υλικό το φέρνει ο
                   υπεύθυνος της αίθουσας.</p>
            </div>
            <div class="service_card">
                <h3>Φωτοαντίγραφα</h3>
                <p>Μπορείτε να φωτοτυπήσετε έντυπο υλικό, εκτός από σπάνιες εκδόσεις, χάρτες,
                   ολόκληρα βιβλία και φθαρμένα αντίτυπα.</p>
            </div>
            <div class="service_card">
                <h3>Ξεναγήσεις</h3>
                <p>Σχολεία και ομάδες μπορούν να επισκεφθούν τη βιβλιοθήκη με ξενάγηση από το προσωπικό.</p>
            </div>
        </div>
            <img src="pictures/library_of_Piraeus.jpg" alt="Η είσοδος της Δημοτικής Βιβλιοθήκης Πειραιά" class="services_img">
        </div>

        <p class="credits">Φωτογραφία: <a href="https://commons.wikimedia.org/wiki/File:Municipal_library_of_Piraeus.jpg" target="_blank" rel="noopener">Magnus Manske</a>, <a href="https://creativecommons.org/licenses/by-sa/3.0" target="_blank" rel="noopener">CC BY-SA 3.0</a>, μέσω Wikimedia Commons.
           Πηγή πληροφοριών: <a href="https://el.wikipedia.org/wiki/Δημοτική_Βιβλιοθήκη_Πειραιά" target="_blank" rel="noopener">Βικιπαίδεια – Δημοτική Βιβλιοθήκη Πειραιά</a></p>
    </section>

    <footer class="library_footer">
        <p>© 2026 Δημοτική Βιβλιοθήκη Πειραιά. Όλα τα δικαιώματα διατηρούνται.</p>
    </footer>

    
    <script src="js/main.js"></script>

</body>
</html>
