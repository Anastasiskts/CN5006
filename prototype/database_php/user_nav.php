<?php
//navigation bar για τον κάθε χρήστη όταν συνδεθεί.


?>
<nav class="navigation">
    <a href="<?php echo $base; ?>dashboard.php" class="Header_image">
        <img src="<?php echo $base; ?>pictures/books.png" alt="Λογότυπο σελίδας" class="nav_pic">
        <span>Βιβλιοθήκη Πειραιά</span>
    </a>

    <button class="phone_menu" id="phone_menu" aria-expanded="false" aria-controls="menu_links" aria-label="Μενού">☰</button>

    <div class="menu_links" id="menu_links">
        <?php if ($_SESSION["role_id"] == 1) { ?>
            <a href="<?php echo $base; ?>member/catalog.php">Κατάλογος</a>
            <a href="<?php echo $base; ?>member/reservations.php">Κρατήσεις</a>
        <?php } else { ?>
            <a href="<?php echo $base; ?>librarian/books.php">Διαχείριση βιβλίων</a>
            <a href="<?php echo $base; ?>librarian/loans.php">Δανεισμοί</a>
        <?php } ?>
        <a href="<?php echo $base; ?>logout.php">Αποσύνδεση</a>
    </div>
</nav>
