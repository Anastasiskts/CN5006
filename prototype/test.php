<?php
require_once 'database_php/connect.php';


// Διαβάζουμε τους ρόλους για να δούμε ότι η σύνδεση δουλεύει
$roles = $conn->query('SELECT * FROM roles')->fetchAll();
echo '<pre>';
print_r($roles);
echo '</pre>';