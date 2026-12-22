<?php


class database
{
    private $host="localhost";

    private $user="root";

    private $pass="";

    private $dbname="parcel_paiso";

    private $conn;

    
   public function __construct()
   {
    $this->conn=new mysqli($this->host,$this->user,$this->pass,$this->dbname);

          if($this->conn->connect_error)
            {
                die("Database connection failed: ". $this->conn->connect_error);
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

   public function rider($Email)  //exist kore kina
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
        (rider_name,rider_email, rider_phone,  gender, dob, shift, password)
        VALUES(?,?,?,?,?,?,?)";

        $stmt=$this->conn->prepare($sql);


        $stmt->bind_param("sssssss",$Name,$Email,$Phone,$Gender,$Dob,$Shift,$hashpassword);

        $success=$stmt->execute();

        $stmt->close();

        return $success;
        
    }

    public function loginRider($Email,$Password)
    {
        $sql="Select id, rider_name,rider_email,password from riders where rider_email=?";

        $stmt =$this->conn->prepare($sql);
        $stmt->bind_param("s",$Email);
        $stmt->execute();

        $result=$stmt->get_result();
        $rider=$result->fetch_assoc();

        $stmt->close();


        if($rider && password_verify($Password,$rider["password"]))
            {
                return $rider;
            }

            return null;
    }



public function parcelExists($TrackingId)
{
    $sql="SELECT id FROM rider_parcels WHERE tracking_id=?";

    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("s",$TrackingId);
    $stmt->execute();
    $stmt->store_result();

    $exist=$stmt->num_rows>0;

    $stmt->close();

    return $exist;
}
public function updateParcelStatus($TrackingId,$Status,$Otp)
{
    $sql="UPDATE rider_parcels
          SET status=?, delivery_otp=?
          WHERE tracking_id=?";

    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("sss",$Status,$Otp,$TrackingId);

    $success=$stmt->execute();

    $stmt->close();

    return $success;
}

public function getParcelStatus($TrackingId)
{
    $sql="SELECT status FROM rider_parcels WHERE tracking_id=?";

    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("s",$TrackingId);
    $stmt->execute();

    $result=$stmt->get_result();
    $parcel=$result->fetch_assoc();

    $stmt->close();

    return $parcel;
}
}


?>