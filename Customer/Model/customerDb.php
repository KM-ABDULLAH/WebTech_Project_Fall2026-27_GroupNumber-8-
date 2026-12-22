<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "customerDb";

    private $conn;
    public function __construct()
    {
       $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
       if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function userExist($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExists($email)
    {
    $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $exist = $stmt->num_rows > 0;
    $stmt->close();
    return $exist;
    }

    public function createuser($name, $phone, $email, $username, $password, $dob, $gender, $city, $address)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (fullname, phone, email, username, password, dob, gender, city, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssss", $name, $phone, $email, $username, $hashpassword, $dob, $gender, $city, $address);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, fullname, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

        public function getParcelsByUser($userId)
    {
        $sql = "SELECT parcel_code, sent_by, expected_date, status FROM parcels WHERE user_id = ? ORDER BY expected_date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function trackParcel($userId, $code)
    {
        $sql = "SELECT parcel_code, sent_by, expected_date, status FROM parcels WHERE user_id = ? AND parcel_code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $userId, $code);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }
}
?>