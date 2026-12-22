
<?php
require_once __DIR__ . "/../../Model/db.php";

$db = new database();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/rider-assigned-deliveries.css">

    <script src="../JS/rider-assigned-deliveries.js" defer></script>

    <title>Assigned Deliveries</title>
</head>

<body>
    <div class="container">

        <div class="sidebar">

            <h2>Courier Management</h2>
            <h3>Rider Menu</h3>

            <p>
                <a href="rider-dashboard.php">Dashboard</a>
            </p>

            <p>Assigned Deliveries</p>

            <p>
                <a href="rider-update-status.php">Update Status</a>
            </p>

        </div>

        <div class="main-content">

            <div class="header">
                <h1>Assigned Deliveries</h1>
                <p>Today's Pickup and Delivery Tasks</p>
            </div>

            <div class="filter-box">

                <label for="typeFilter">Filter By Type:</label>

                <select id="typeFilter">
                    <option value="All">All Parcels</option>
                    <option value="Pickup">Pickup</option>
                    <option value="Delivery">Delivery</option>
                </select>

            </div>

            <table class="parcel-table">

                <tr>
                    <th>Tracking ID</th>
                    <th>Receiver Name</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <tr>
                    <td>CR001</td>
                    <td>Rahim Ahmed</td>
                    <td class="parcelType">Pickup</td>

                    <td>
                        <?php
                        $parcel = $db->getParcelStatus("CR001");
                        echo htmlspecialchars($parcel["status"] ?? "Pending");
                        ?>
                    </td>

                    <td>
                        <button type="button" class="viewBtn" value="CR001">
                            View Details
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>CR002</td>
                    <td>Karim Hasan</td>
                    <td class="parcelType">Delivery</td>

                    <td>
                        <?php
                        $parcel = $db->getParcelStatus("CR002");
                        echo htmlspecialchars($parcel["status"] ?? "In Progress");
                        ?>
                    </td>

                    <td>
                        <button type="button" class="viewBtn" value="CR002">
                            View Details
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>CR003</td>
                    <td>Nusrat Jahan</td>
                    <td class="parcelType">Delivery</td>

                    <td>
                        <?php
                        $parcel = $db->getParcelStatus("CR003");
                        echo htmlspecialchars($parcel["status"] ?? "Delivered");
                        ?>
                    </td>

                    <td>
                        <button type="button" class="viewBtn" value="CR003">
                            View Details
                        </button>
                    </td>
                </tr>

            </table>

        </div>

    </div>
</body>
</html>
