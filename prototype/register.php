<?php
require_once("database_php/connect.php");
require_once("database_php/users.php");

$errors =[];
$username= "";
$email = "";
$roleId = 0;

if($_SERVER["REQUEST_METHOD"] == "POST"){//διαβαζουμε τα παιδια της φορμας 
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $roleId = (int)$_POST["role_id"];
    $code = trim($_POST["reg_code"]);

    /**ελεγχοι εγκυρότητας */
    if(strlen($username) < 3|| strlen($username) > 50){
        $errors[] = "Το username πρέπει να έχει 3 εώς 50 χαρακτήρες";
    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[] = "Το email δεν είναι έγκυρο";
    }
    if(strlen($password) <8 ){
        $errors[] = "ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες";
    }
    if($password != $confirm){
        $errors[] = "οι κωδικοί δεν ταιριάζουν";
    }

    if($roleId == 1){
        if ($code !="MEMB2026") {
            $errors[] = "Λάθος κωδικός εγγραφής μέλους";
        }
    }
    elseif ($roleId == 2){  
        if ($code != "LIBR2026") {
            $errors[]= "Λάθος κωδικός εγγραφής βιβλιοθηκονόμου";
        }
    }
    else {  
        $errors[] = "Επιλέξτε ρόλο";
    }

    //έλεγχος βάσης δεδομένων
    if(empty($errors)){
        $user = new User($conn);

        if($user ->emailExists($email)){    
            $errors[] = "Υπάρχει ήδη λογαριασμός σε αυτό το email"; 
        }
        if($user->usernameExists($username)){
            $errors[] = "Υπάρχει ήδη χρήστης με αυτό το Username";
        }

        if(empty($errors)){ 
            $user->create($username, $email, $password, $roleId);
            header("Location: login.php?registered=1");
            exit;
        }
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

    
        
        <nav class="navigation">
            <a href="index.php" class="Header_image">
            <img src="pictures/books.png" alt="Λογότυπο σελίδας" class="nav_pic">
            <span>Βιβλιοθήκη Πειραιά</span>
            </a>

            <button class="phone_menu" id="phone_menu" aria-expanded="false" aria-controls="nav_links" aria-label="Μενού">☰</button>

            <div class="menu_links" id="menu_links">
                <a href="index.php#about">Σχετικά</a>
                <a href="index.php#location">Βιβλία</a>
                <div class="d_menu">
                    <button class="drop_button" id="member_button" aria-expanded="false" aria-controls="member_menu">Είσαι μέλος; ⇩</button>
                        <div class="dropdown_menu" id="member_menu">
                            <a href="login.php">Σύνδεση</a>
                            <a href="register.php">Εγγραφή</a>
                        </div>
                </div>
            </div>
        </nav>
    
    <section class="form_section">
        <h1>Εγγραφή</h1>
    <?php
    if(!empty($errors)){
        echo'<div class="error_box"><ul>';
        foreach ($errors as $error) {
             echo '<li>' . htmlspecialchars($error) .'</li>';

        }
        echo'</ul></div>';
    }
    ?>
    <form id="register_form" method="post" action="register.php" novalidate>
        <label for="username">Username </label>
        <input type="text" id="username" name="username"
            value="<?php echo htmlspecialchars($username); ?>">
        <small class="field_error" id="username_error"></small>

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
            value="<?php echo htmlspecialchars($email); ?>">
        <small class="field_error" id="email_error"></small>

        <label for="password">Κωδικός</label>
        <input type="password" id="password" name="password">
        <small class="field_error" id="password_error"></small>

        <label for="confirm_password">Επιβεβαιώση κωδικού</label>
        <input type="password" id="confirm_password" name="confirm_password">
        <small class="field_error" id="confirm_password_error"></small>

        <label for="role_id">Ρόλος</label>
        <select id="role_id" name="role_id">
            <option value="">Επιλέξτε ρόλο:</option>
            <option value="1" <?php if ($roleId ==1) echo'selected'; ?>>Μέλος</option>
            <option value="2" <?php if ($roleId ==2) echo'selected'; ?>>Βιβλιοθηκονόμος</option>
        </select>
        <small class="field_error" id="role_id_error"></small>

        <label for="reg_code">Κωδικός εγγραφής</label>
        <input type="text" id="reg_code" name="reg_code">
        <small class="field_error" id="reg_code_error"></small>

        <button type="submit">Εγγραφή</button>
        <p>Έχεις ηδη λογαριασμό;<a href="login.php">Σύνδεση</a></p>

    </form>
    </section>
    <script src="js/main.js"></script>
    <script src="js/register.js"></script>
</body>

</html>