<?php
['view' => $view, 'router' => $router] = require __DIR__ . '/paths.php';
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer sign up – ParcelPaiso?</title>
  <link rel="stylesheet" href="<?= $view ?>/css/style.css">
  <link rel="stylesheet" href="<?= $view ?>/css/signup.css">
</head>
<body data-router="<?= $router ?>">
  <nav class="navbar">
    <a class="logo" href="<?= $router ?>"><img src="<?= $view ?>/image/logo.png" alt="Parcel Paiso?"></a>
    <div class="nav-links"><a href="<?= $router ?>?page=business&mode=login">Log in</a></div>
  </nav>

  <main class="wrap">
    <div class="card">
      <h1>Create your customer account</h1>
      <p class="sub">Tell us about you and your damn business.</p>

      <form id="signupForm" method="post" action="<?= $router ?>?page=signup">
        <h2>Business details</h2>
        <div class="form-group">
          <label for="business">Business name</label>
          <input id="business" name="business" value="<?= htmlspecialchars($old['business'] ?? '') ?>" required placeholder="Allah Vorosha Company">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="type">Business type</label>
            <select id="type" name="type" required>
              <option value="">Select type</option>
              <option <?= ($old['type'] ?? '') === 'Online shop' ? 'selected' : '' ?>>Online shop</option>
              <option <?= ($old['type'] ?? '') === 'Retail store' ? 'selected' : '' ?>>Retail store</option>
              <option <?= ($old['type'] ?? '') === 'Wholesaler' ? 'selected' : '' ?>>Wholesaler</option>
              <option <?= ($old['type'] ?? '') === 'Restaurant / food' ? 'selected' : '' ?>>Restaurant / food</option>
              <option <?= ($old['type'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label for="city">City</label>
            <input id="city" name="city" value="<?= htmlspecialchars($old['city'] ?? '') ?>" required placeholder="Kashimpur">
          </div>
        </div>
        <div class="form-group">
          <label for="address">Pickup address</label>
          <textarea id="address" name="address" rows="2" required placeholder="House, road, area"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
        </div>

        <h2>Contact Details</h2>
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full name</label>
            <input id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required placeholder="Pasa Bhai">
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" type="tel" required pattern="01[0-9]{9}" placeholder="01XXXXXXXXX" title="11 digits, starting with 01">
          </div>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" type="email" required placeholder="allahvhorosha@business.com">
          <span class="error" id="emailMsg"></span>
        </div>

        <h2>Password</h2>
        <div class="form-row">
          <div class="form-group">
            <label for="pass">Password</label>
            <input id="pass" name="pass" type="password" required minlength="6">
          </div>
          <div class="form-group">
            <label for="pass2">Confirm password</label>
            <input id="pass2" name="pass2" type="password" required>
          </div>
        </div>

        <div class="check">
          <input type="checkbox" id="terms" name="terms" required>
          <label for="terms">I agree to all the terms and conditions.</label>
        </div>

        <p class="error" id="formError"></p>
        <?php foreach ($errors as $e): ?>
          <p class="error" style="display:block;"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
        <button class="btn btn-full" type="submit">Create account</button>
      </form>
      <p class="switch">Already have an account? <a href="<?= $router ?>?page=business&mode=login">Log in</a></p>
    </div>
  </main>

  <script src="<?= $view ?>/js/signup.js"></script>
</body>
</html>
