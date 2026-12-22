<?php
['view' => $view, 'router' => $router] = require __DIR__ . '/paths.php';
$businessName = $businessName ?? '';
$userEmail = $userEmail ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard – ParcelPaiso?</title>
  <link rel="stylesheet" href="<?= $view ?>/css/style.css">
  <link rel="stylesheet" href="<?= $view ?>/css/dashboard.css">
</head>
<body data-router="<?= $router ?>">
  <nav class="navbar">
    <a class="logo" href="<?= $router ?>"><img src="<?= $view ?>/image/logo.png" alt="Parcel Paiso?"></a>
    <div class="nav-links">
      <span style="background-color:#DC143C; color: white;"><?= htmlspecialchars($businessName) ?></span> <span>|</span>
      <span><?= htmlspecialchars($userEmail) ?></span> <span>|</span>
      <a class="logout" href="<?= $router ?>?page=logout">Log out</a>
    </div>
  </nav>

  <div class="layout">
    <div class="menu">
      <a tabindex="0" onclick="showPage('overview')">Overview</a>
      <a tabindex="0" onclick="showPage('request')">Request a rider</a>
      <a tabindex="0" onclick="showPage('ongoing')">Ongoing orders</a>
      <a tabindex="0" onclick="showPage('history')">Order history</a>
      <h1><strong>Welcome to our <span style="color:white; background-color: #DC143C;">"<?= htmlspecialchars($businessName) ?>"</span> Buddy..!!</strong></h1>
    </div>

    <div class="content">

      <div class="page show" id="overview">
        <p><strong>Ongoing orders:</strong>  <strong style="color: #DC143C;" id="statOngoing">0</strong></p>
        <p><strong>Delivered: </strong><strong style="color: #DC143C;" id="statDelivered">0</strong></p>
        <p><strong>Waiting for a rider: </strong><strong style="color: #DC143C;" id="statPending">0</strong></p>
        <h2>Recent orders</h2>
        <div id="recentTable"></div>
      </div>

      <div class="page" id="request">
        <h1>Request a rider</h1>
        <div id="successMsg"></div>
        <form id="requestForm" class="card">
          <div class="form-group">
            <label for="rName">Receiver name</label>
            <input id="rName" required placeholder="Pasa Bhai">
          </div>
          <div class="form-group">
            <label for="rPhone">Receiver phone</label>
            <input id="rPhone" type="tel" required pattern="01[0-9]{9}" placeholder="01XXXXXXXXX">
          </div>
          <div class="form-group">
            <label for="rAddress">Delivery address</label>
            <textarea id="rAddress" rows="2" required></textarea>
          </div>
          <div class="form-group">
            <label for="item">What is inside?</label>
            <input id="item" required placeholder="e.g. 2 Boxer">
          </div>
          <div class="form-group">
            <label for="weight">Weight (kg)</label>
            <input id="weight" type="number" min="1" value="1" required>
          </div>
          <div class="form-group">
            <label for="service">Service</label>
            <select id="service">
              <option value="60">Standard (60 ৳)</option>
              <option value="120">Express (120 ৳)</option>
              <option value="180">Same day (180 ৳)</option>
            </select>
          </div>
          <p>Delivery charge: <strong id="price">৳ 60</strong></p>
          <button class="btn btn-full" type="submit">Request rider</button>
        </form>
      </div>

      <div class="page" id="ongoing">
        <h1>Ongoing orders</h1>
        <div id="ongoingTable"></div>
      </div>

      <div class="page" id="history">
        <h1>Order history</h1>
        <input id="search" type="search" placeholder="Search by order ID or receiver">
        <br><br>
        <div id="historyTable"></div>
      </div>

    </div>
  </div>

  <script src="<?= $view ?>/js/dashboard.js"></script>
</body>
</html>
