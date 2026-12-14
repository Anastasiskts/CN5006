<?php

class Authorize{

    public static function start(){   //αν δεν έχει αρχίσει session, ξεκιναει καινούργιο
        if (session_status() == PHP_SESSION_NONE){
            session_start();
        }
    }


    //για σύνδεση χρήστη και αποθήκευση των στοιχείων του στο session
    public static function login($user)  
    { 
        self::start();
        session_regenerate_id(true);//νεο session id για extra ασφάλεια
        $_SESSION['user_id'] = $user ['user_id'];
        $_SESSION['username'] = $user ['username'];
        $_SESSION['role_id'] = $user ['role_id'];
    }

    public static function isLoggedIn(){
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin($loginPage = "login.php"){//αν ο χρήστης δεν είναι συνδεμένος τον στέλνει στην σελίδα σύνδεσης  
        if(!self::isLoggedIn()){
            header("Location: ". $loginPage);
            exit;
        }
    }    

    public static function requireRole($roleId, $loginPage = "login.php"){

        self::requireLogin($loginPage);
        if ($_SESSION['role_id'] != $roleId) {
            http_response_code(403);
            $base = dirname($loginPage);   
            echo "<!doctype html><html lang='el'><head><meta charset='utf-8'>";
            echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
            echo "<title>Forbidden Action</title>";
            echo "<link rel='stylesheet' href='" . $base . "/css/style.css'></head><body>";
            echo "<section class='form_section'>";
            echo"<h1>Forbidden Action</h1>";
            echo"<p>Δεν επιτρέπεται η πρόσβαση</p>";
            echo "<p><a href='" . $base . "/dashboard.php'>Επιστροφή στο dashboard</a></p>";
            echo "</section></body></html>";
            exit;
        }
    }

    public static function logout(){
        self::start();
        $_SESSION = [];
        session_destroy();
    }
}