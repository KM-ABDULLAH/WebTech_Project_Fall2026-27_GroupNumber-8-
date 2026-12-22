<?php

class Database
{
    private $host="localhost";
    private $user="root";
    private $pass="";
    private $dbname="parcel_paiso";
    private $conn;

    public function __construct()
    {
        $this->conn=new mysqli($this->host,$this->user,$this->pass);

        if($this->conn->connect_error)
        {
            die("Database connection failed: ".$this->conn->connect_error);
        }

        $this->conn->query("CREATE DATABASE IF NOT EXISTS $this->dbname");
        $this->conn->select_db($this->dbname);
        $this->conn->set_charset("utf8mb4");
        $this->createTables();
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    private function createTables()
    {
        $tables=[
            "admins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                phone VARCHAR(15) NOT NULL,
                gender VARCHAR(10) NOT NULL,
                password VARCHAR(255) NOT NULL
            )",
            "businesses (
                id INT AUTO_INCREMENT PRIMARY KEY,
                business_name VARCHAR(100) NOT NULL,
                business_type VARCHAR(50) NOT NULL,
                city VARCHAR(60) NOT NULL,
                address VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                phone VARCHAR(11) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fullname VARCHAR(100) NOT NULL,
                phone VARCHAR(15) NOT NULL,
                email VARCHAR(100) NOT NULL,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                dob DATE,
                gender VARCHAR(10),
                city VARCHAR(60),
                address VARCHAR(255)
            )",
            "riders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                rider_name VARCHAR(100) NOT NULL,
                rider_phone VARCHAR(15) NOT NULL,
                rider_email VARCHAR(100) NOT NULL UNIQUE,
                gender VARCHAR(10),
                dob DATE,
                shift VARCHAR(100),
                password VARCHAR(255) NOT NULL
            )",
            "orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_code VARCHAR(20) NOT NULL UNIQUE,
                business_id INT NOT NULL,
                admin_id INT,
                receiver_name VARCHAR(100) NOT NULL,
                receiver_phone VARCHAR(11) NOT NULL,
                address VARCHAR(255) NOT NULL,
                item VARCHAR(150) NOT NULL,
                weight_kg INT NOT NULL DEFAULT 1,
                price INT NOT NULL,
                status VARCHAR(30) NOT NULL DEFAULT 'Pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
                FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
            )",
            "customer_parcels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                parcel_code VARCHAR(50),
                user_id INT,
                order_id INT UNIQUE,
                sent_by VARCHAR(100),
                expected_date DATE,
                status VARCHAR(30) DEFAULT 'Pending',
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
            )",
            "rider_parcels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tracking_id VARCHAR(50),
                rider_id INT,
                order_id INT UNIQUE,
                status VARCHAR(30) DEFAULT 'Pending',
                delivery_otp VARCHAR(10),
                proof_file VARCHAR(255),
                FOREIGN KEY (rider_id) REFERENCES riders(id) ON DELETE SET NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
            )"
        ];

        foreach($tables as $table)
        {
            $this->conn->query("CREATE TABLE IF NOT EXISTS $table");
        }
    }

    // admin
    public function admin($Email)   
    {
        $sql="SELECT id FROM admins WHERE email=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $stmt->store_result();
        $exist=$stmt->num_rows>0;
        $stmt->close();
        return $exist;
    }

    public function createAdmin($Name,$Email,$Phone,$Gender,$Password)
    {
        $hashpassword=password_hash($Password,PASSWORD_DEFAULT);
        $sql="INSERT INTO admins (name,email,phone,gender,password) VALUES(?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("sssss",$Name,$Email,$Phone,$Gender,$hashpassword);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginAdmin($Email,$Password)
    {
        $sql="SELECT id,name,email,password FROM admins WHERE email=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $admin=$stmt->get_result()->fetch_assoc();
        $stmt->close();

        if($admin && password_verify($Password,$admin["password"]))
        {
            return $admin;
        }
        return null;
    }

    public function assignOrderAdmin($OrderId,$AdminId)
    {
        $sql="UPDATE orders SET admin_id=? WHERE id=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ii",$AdminId,$OrderId);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    // business
    public function findBusiness($Email)
    {
        $sql="SELECT * FROM businesses WHERE email=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $business=$stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $business;
    }

    public function createBusiness($data)
    {
        $hashpassword=password_hash($data["pass"],PASSWORD_DEFAULT);
        $sql="INSERT INTO businesses
        (business_name,business_type,city,address,full_name,phone,email,password_hash)
        VALUES(?,?,?,?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ssssssss",$data["business"],$data["type"],$data["city"],
            $data["address"],$data["name"],$data["phone"],$data["email"],$hashpassword);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    // orders
    public function getOrders($BusinessId)
    {
        $sql="SELECT order_code AS id, receiver_name AS receiver, item,
        DATE(created_at) AS date, price, status
        FROM orders WHERE business_id=? ORDER BY orders.id DESC";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("i",$BusinessId);
        $stmt->execute();
        $orders=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $orders;
    }

    public function createOrder($values)
    {
        $sql="INSERT INTO orders
        (order_code,business_id,receiver_name,receiver_phone,address,item,weight_kg,price)
        VALUES(?,?,?,?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("sissssii",...$values);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    // users
    public function user($Username)   
    {
        $sql="SELECT id FROM users WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Username);
        $stmt->execute();
        $stmt->store_result();
        $exist=$stmt->num_rows>0;
        $stmt->close();
        return $exist;
    }

    public function createUser($Fullname,$Phone,$Email,$Username,$Password,$Dob,$Gender,$City,$Address)
    {
        $hashpassword=password_hash($Password,PASSWORD_DEFAULT);
        $sql="INSERT INTO users
        (fullname,phone,email,username,password,dob,gender,city,address)
        VALUES(?,?,?,?,?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("sssssssss",$Fullname,$Phone,$Email,$Username,$hashpassword,
            $Dob,$Gender,$City,$Address);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($Username,$Password)
    {
        $sql="SELECT id,fullname,username,password FROM users WHERE username=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Username);
        $stmt->execute();
        $user=$stmt->get_result()->fetch_assoc();
        $stmt->close();

        if($user && password_verify($Password,$user["password"]))
        {
            return $user;
        }
        return null;
    }

    // customer parcels
    public function createCustomerParcel($ParcelCode,$UserId,$SentBy,$ExpectedDate,$OrderId=null)
    {
        $sql="INSERT INTO customer_parcels (parcel_code,user_id,order_id,sent_by,expected_date)
        VALUES(?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("siiss",$ParcelCode,$UserId,$OrderId,$SentBy,$ExpectedDate);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getCustomerParcels($UserId)
    {
        $sql="SELECT * FROM customer_parcels WHERE user_id=? ORDER BY id DESC";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("i",$UserId);
        $stmt->execute();
        $parcels=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $parcels;
    }

    // riders
    public function rider($Email)  
    {
        $sql="SELECT id FROM riders WHERE rider_email=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $stmt->store_result();
        $exist=$stmt->num_rows>0;
        $stmt->close();
        return $exist;
    }

    public function createRider($Name,$Email,$Phone,$Gender,$Dob,$Shift,$Password)
    {
        $hashpassword=password_hash($Password,PASSWORD_DEFAULT);

        if(is_array($Shift))
        {
            $Shift=implode(",",$Shift);
        }

        $sql="INSERT INTO riders
        (rider_name,rider_email,rider_phone,gender,dob,shift,password)
        VALUES(?,?,?,?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("sssssss",$Name,$Email,$Phone,$Gender,$Dob,$Shift,$hashpassword);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginRider($Email,$Password)
    {
        $sql="SELECT id,rider_name,rider_email,password FROM riders WHERE rider_email=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();
        $rider=$stmt->get_result()->fetch_assoc();
        $stmt->close();

        if($rider && password_verify($Password,$rider["password"]))
        {
            return $rider;
        }
        return null;
    }

    // rider parcels
    public function createRiderParcel($TrackingId,$OrderId,$RiderId,$DeliveryOtp)
    {
        $sql="INSERT INTO rider_parcels (tracking_id,order_id,rider_id,delivery_otp)
        VALUES(?,?,?,?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("siis",$TrackingId,$OrderId,$RiderId,$DeliveryOtp);
        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getRiderParcels($RiderId=null)
    {
        if($RiderId===null)
        {
            $result=$this->conn->query("SELECT * FROM rider_parcels ORDER BY id DESC");
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        $sql="SELECT * FROM rider_parcels WHERE rider_id=? ORDER BY id DESC";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("i",$RiderId);
        $stmt->execute();
        $parcels=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $parcels;
    }

    public function updateRiderParcel($Id,$Status,$ProofFile,$RiderId=null)
    {
        $sql="UPDATE rider_parcels SET status=?, proof_file=? WHERE id=?";
        if($RiderId!==null)
        {
            $sql.=" AND rider_id=?";
        }
        $stmt=$this->conn->prepare($sql);

        if($RiderId===null)
        {
            $stmt->bind_param("ssi",$Status,$ProofFile,$Id);
        }
        else
        {
            $stmt->bind_param("ssii",$Status,$ProofFile,$Id,$RiderId);
        }

        $success=$stmt->execute();
        $stmt->close();
        return $success;
    }
}

class Business
{
    public static function findByEmail($Email)
    {
        return (new Database())->findBusiness($Email);
    }

    public static function create($data)
    {
        return (new Database())->createBusiness($data);
    }
}

class Order
{
    public static function all($BusinessId)
    {
        return (new Database())->getOrders($BusinessId);
    }

    public static function create($values)
    {
        return (new Database())->createOrder($values);
    }
}
?>