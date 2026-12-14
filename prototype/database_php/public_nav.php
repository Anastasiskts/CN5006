<?php
/**
 * Μπάρα πλοήγησης των δημόσιων σελίδων (index, σχετικά, βρείτε μας, σύνδεση, εγγραφή).
 */
?>
<nav class="navigation">
    <a href="index.php" class="Header_image">
        <img src="pictures/books.png" alt="Λογότυπο σελίδας" class="nav_pic">
        <span>Βιβλιοθήκη Πειραιά</span>
    </a>

    <button class="phone_menu" id="phone_menu" aria-expanded="false" aria-controls="menu_links" aria-label="Μενού">☰</button>

    <div class="menu_links" id="menu_links">
        <a href="about.php">Σχετικά</a>
        <a href="location.php">Βρείτε μας</a>
        <div class="d_menu">
            <button class="drop_button" id="member_button" aria-expanded="false" aria-controls="member_menu">Είσαι μέλος; ▼</button>
            <div class="dropdown_menu" id="member_menu">
                <a href="login.php">Σύνδεση</a>
                <a href="register.php">Εγγραφή</a>
            </div>
        </div>
    </div>
</nav>
