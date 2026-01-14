<?php
class User extends Database {
    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->conn, $username);
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($this->conn, $query);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Dalam produksi, gunakan password_verify(). 
            // Untuk contoh ini kita gunakan perbandingan string biasa sesuai input awal Anda.
            if ($password == $user['password']) {
                return $user;
            }
        }
        return false;
    }
}