<?php
//get the database configuration file
require_once 'database.php';

class student{
   private $conn;
   private $table = 'tbl_student';

    //student properties
    public function __construct(){
        $database = new Database();
        $this->conn = $database->getConnection();

        // Check if connection is established
        if ($this->conn === null) {
            // If connection failed, show an error message
            die("Connection to the database failed.");
        }
}

public function create($first_name, $email) {
    $sql  = "INSERT INTO " . $this->table . " (first_name, email) VALUES (?, ?)";
    $stmt = $this->conn->prepare($sql); 
    return $stmt->execute([$first_name, $email]);
}

public function readAll() {
    $sql  = "SELECT * FROM ". $this->table;
    $stmt = $this->conn->query($sql); 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getById($id) {
    $sql  = "SELECT * FROM " . $this->table . " WHERE id = ?";
    $stmt = $this->conn->prepare($sql); 
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);

}

public function update($id, $first_name, $email) {
    $sql  = "UPDATE " . $this->table . " SET first_name = ?, email = ? WHERE id = ?";
    $stmt = $this->conn->prepare($sql); 
    return $stmt->execute([$first_name, $email, $id]);
}

public function delete($id) {
    $sql  = "DELETE FROM " . $this->table . " WHERE id = ?";
    $stmt = $this->conn->prepare($sql); 
    return $stmt->execute([$id]);
}


}
?>