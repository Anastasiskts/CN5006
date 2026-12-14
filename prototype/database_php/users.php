<?php

class User{
 
private $conn; /**συνδεση με την βαση */

 
    
    public function __construct($conn) {  
        $this->conn = $conn;
    }

    public function emailExists($email)//ελέγχει αν υπάρχει χρήστης με το ίδιο email 
    {
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
    
    
        if ($row) {
            return true;
        }
        return false;
    }    

    public function usernameExists($username)//ελεγχει αν υπάρχει ξανά το ίδιο username 
    {
        $stmt = $this->conn->prepare("SELECT username FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $row = $stmt->fetch();

            if ($row) { 
                return true;
            }
            return false;
    }        

    public function create($username, $email, $password, $role_id) //δημιουργεί τον χρήστη 
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("INSERT INTO users (username, email,password_hash,role_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hash, $role_id]);
    }

    //Για την σύνδεση,βρισκει αν υπάρχει χρήστης με βάση το mail
    public function findWithEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT user_id, username,password_hash, role_id FROM users WHERE email = ? ");
        $stmt-> execute([$email]);
        return $stmt->fetch();
    }

}