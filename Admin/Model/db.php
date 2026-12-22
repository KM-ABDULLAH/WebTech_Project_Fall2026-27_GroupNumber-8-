<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "parcel_paiso";

    private $conn;

    // Connects when the object is created
    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Closes the connection when the object is finished
    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    // Is this email already registered?
    public function adminExist($email)
    {
        $sql = "SELECT id FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    // Save a new admin (the password is hashed, never stored as typed)
    public function createAdmin($name, $email, $phone, $gender, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (name, email, phone, gender, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $gender, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Find the admin by email and check the password; returns the admin row or null
    public function loginAdmin($email, $password)
    {
        $sql = "SELECT id, name, email, password FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        if($admin && password_verify($password, $admin["password"]))
        {
            return $admin;
        }
        return null;
    }
}
?>