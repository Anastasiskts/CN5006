<?php
require_once("database_php/connect.php");
require_once("database_php/users.php");
require_once("database_php/authorize.php");

//αν ειναι συνδεμένος ηδη, μεταφέρεται απευθείας στο dashboard
if(Authorize::isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";


if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || $password == "") {
        $error = "Συμπληρώστε σωστό email και κωδικό";
    } else {
        $user = new User($conn);
        $found = $user->findWithEmail($email);

        // password_verify: συγκρίνει τον κωδικό με το hash της βάσης
        if ($found && password_verify($password, $found["password_hash"])) {
            Authorize::login($found);
            header("Location: dashboard.php");
            exit;
        }
        $error = "Λάθος email ή κωδικός.";
    }
}

?>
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

    <section class="form_section">
        <h1>Σύνδεση</h1>

        <?php
        if (isset($_GET["registered"])) {
            echo '<p class="success_box">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</p>';
        }
        if ($error != "") {
            echo '<div class="error_box">' . htmlspecialchars($error) . '</div>';
        }
        ?>

        <form id="login_form" method="post" action="login.php" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <small class="field_error" id="email_error"></small>

            <label for="password">Κωδικός</label>
            <input type="password" id="password" name="password">
            <small class="field_error" id="password_error"></small>

            <button type="submit">Σύνδεση</button>
            <p>Δεν έχεις λογαριασμό; <a href="register.php"> Εγγραφή</a></p>
        </form>
    </section>

    <script src="js/main.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
