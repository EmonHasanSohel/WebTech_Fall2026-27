<?php 
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "sahayata_db";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");    
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function adminExist($email, $nid)
    {
        $sql = "SELECT id FROM admins WHERE email = ? OR nid = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $nid);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }
    
    public function createAdmin($name, $email, $phone, $gender, $age, $address, $nid, $nid_doc, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (name, email, phone, gender, age, address, nid, nid_doc, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssissss", $name, $email, $phone, $gender, $age, $address, $nid, $nid_doc, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success; 
    }

    public function loginAdmin($email, $password)
    {
        $sql = "SELECT id, name, email, password FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return null;
    }
}
?>