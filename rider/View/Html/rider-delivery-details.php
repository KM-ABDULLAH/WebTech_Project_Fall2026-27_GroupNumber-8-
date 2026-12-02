
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Details</title>
    <link rel="stylesheet" href="../css/rider-delivery-details.css">
    <script src="../JS/rider-delivery-details.js" defer></script>
</head>
<body>

    <div class="container">

        <div class="sidebar">
            
            <h2>Courier Management</h2>
            <h3>Rider Menu</h3>

            
       <p>
        <a href="rider-dashboard.php">Dashboard</a>
    </p>


  <p>
        <a href="rider-assigned-deliveries.php">Assigned Deliveries</a>
    </p>


 <p>
        <a href="rider-update-status.php">Update Status</a>
    </p>
        </div>

        <div class="main-content">

            <div class="header">
                <h1>Delivery Details</h1>
                
                 <p>Parcel Information</p>
            </div>

            <div class="details-box">

             <table>
        <tr>
            <td>Tracking ID:</td>
             
            <td id="parcelId"></td>
        </tr>

        <tr>
            <td>Receiver Name:</td>
              
            <td id="receiverName"></td>
        </tr>

        <tr>
            <td>Parcel Type:</td>
             
            <td id="parcelType"></td>
        </tr>

        <tr>
            <td>Status:</td>
            <td id="parcelStatus"></td>
        </tr>

        <tr>
            <td>Receiver Phone:</td>
            
            <td id="receiverPhone"></td>
        </tr>

        <tr>
            <td>Delivery Address:</td>
            
            <td id="deliveryAddress"></td>
        </tr>

    </table>

    <a href="rider-assigned-deliveries.php">
       
        Back to Assigned Deliveries </a>

            </div>

        </div>

    </div>

</body>
</html>
