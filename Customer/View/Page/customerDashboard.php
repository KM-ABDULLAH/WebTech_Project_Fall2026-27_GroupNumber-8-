<?php
include "../../Controller/CustomerDashboardController.php";
?>
<!DOCTYPE html>
<html lang = "en-US">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../Design/customer.css">
</head>

<body>
    <img src="../Image/logo.png" id="logo" alt="ParcelPaiso logo">
    <div class = "header">
        <h1>My Dashboard</h1>
        <p>Welcome Back, <?php echo htmlspecialchars($_SESSION["username"]); ?>! Track your deliveries here.</p>
    </div>

    <div class="topnav">
        <a href="customerLogin.php?logout=1" class="logout">Logout</a>
        <a href="customerDashboard.php" class="active">Dashboard</a>
    </div>

    <div class="dashboard">
        <div class="dash-grid">
            <div class="dash-card">
                <h2><?php echo $TotalOrders; ?></h2>
                <p>Total Orders</p>
            </div>
            <div class="dash-card">
                <h2><?php echo $DeliveredCount; ?></h2>
                <p>Delivered</p>
            </div>
        </div>

        <h3>My Recent Deliveries</h3>
        <div class="table-wrap">
            <table class="parcel-table">
                <tr>
                    <th>Parcel ID</th>
                    <th>Sent By</th>
                    <th>Expected</th>
                    <th>Status</th>
                </tr>
                <?php foreach($Parcels as $P) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($P["parcel_code"]); ?></td>
                    <td><?php echo htmlspecialchars($P["sent_by"]); ?></td>
                    <td><?php echo date("d M Y", strtotime($P["expected_date"])); ?></td>
                    <td><span class="status <?php echo htmlspecialchars($P["status"]); ?>"><?php echo statusLabel($P["status"]); ?></span></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <h3 id="track">Track a Parcel</h3>
        <form id="trackForm" method="post" action="#track" novalidate>
            <fieldset>
                <legend>Parcel Tracking</legend>
                <table>
                    <tr>
                        <td><label for="parcelId">Parcel ID:</label></td>
                        <td><input type="text" id="parcelId" name="parcelId" placeholder="e.g. PP-1042" value="<?php echo htmlspecialchars($ParcelId); ?>" required>
                        <span class="error" id="ParcelError"><?php echo $ParcelError; ?></span></td>
                    </tr>
                </table>
            </fieldset>
            <button type="submit" class="btn">Track</button>
        </form>
       <div id="TrackResult">
        <?php if($TrackResult) { ?>
            <table class="parcel-table">
                <tr>
                    <th>Parcel ID</th>
                    <th>Sent By</th>
                    <th>Expected</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <td><?php echo htmlspecialchars($TrackResult["parcel_code"]); ?></td>
                    <td><?php echo htmlspecialchars($TrackResult["sent_by"]); ?></td>
                    <td><?php echo date("d M Y", strtotime($TrackResult["expected_date"])); ?></td>
                    <td><span class="status <?php echo htmlspecialchars($TrackResult["status"]); ?>"><?php echo statusLabel($TrackResult["status"]); ?></span></td>
                </tr>
            </table>
        <?php } ?>
        </div>

    <div class="footer">
        <h5>Created by Sumaita Tasnim</h5>
    </div>
</body>
</html>