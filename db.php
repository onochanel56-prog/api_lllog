<?php
require_once 'config.php';

class Database extends Config {
    public function fetch($id = 0){
        if ($id != 0){
            $sql = "SELECT * FROM users WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id'=>$id]);
        } else {
            $sql = "SELECT * FROM users";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($name, $email, $phone){
        $sql = "INSERT INTO users (name,email,phone) VALUES (:name,:email,:phone)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name'=>$name,
            'email'=>$email,
            'phone'=>$phone
        ]);
    }

    public function update($name,$email,$phone,$id){
        $sql = "UPDATE users SET name=:name,email=:email,phone=:phone WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name'=>$name,
            'email'=>$email,
            'phone'=>$phone,
            'id'=>$id
        ]);
    }
}
?>
