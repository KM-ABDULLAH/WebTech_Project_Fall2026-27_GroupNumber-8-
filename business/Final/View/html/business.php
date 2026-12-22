<?php
['view' => $view, 'router' => $router] = require __DIR__ . '/paths.php';
$rememberedEmail = $rememberedEmail ?? '';
$loginError = $loginError ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Business – ParcelPaiso?</title>
  <link rel="stylesheet" href="<?= $view ?>/css/style.css">
  <link rel="stylesheet" href="<?= $view ?>/css/business.css">
</head>
<body data-router="<?= $router ?>">
  <nav class="navbar">
    <a class="logo" href="<?= $router ?>"><img src="<?= $view ?>/image/logo.png" alt="Parcel Paiso?"></a>
    <div class="nav-links"><a href="<?= $router ?>">&larr; Home</a></div>
  </nav>

  <main class="wrap">
    <!-- LOGIN: shown when the URL has ?mode=login -->
    <section class="card hidden" id="loginBox">
      <h1>Business login</h1>
      <p class="sub"><strong>Welcome back Buddy..!!</strong><br>Log in and manage your deliveries.<br><strong>Hurry up..</strong>Customers are going <strong>crazy...!!</strong></p>
      <form id="loginForm" method="post" action="<?= $router ?>?page=login">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="text" id="email" name="email" required placeholder="SantirChele@business.com" value="<?= htmlspecialchars($rememberedEmail, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <span class="error" id="mailErr"></span>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="ami_j_shudhu_tomar">
        </div>
        <span class="error" id="passErr"></span>
        <div class="form-group">
          <label><input type="checkbox" name="remember" style="width:auto;" <?= $rememberedEmail ? 'checked' : '' ?>> Remember my email</label>
        </div>
        <?php if (!empty($loginError)): ?>
          <span class="error" style="display:block;"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
        <button class="btn btn-full" type="submit">Log in</button>
      </form>
      <p class="switch"><a href="#" onclick="alert('Forgot password page is part of the public pages.'); return false;">Forgot password?</a></p>
      <p class="switch">New here? <a href="<?= $router ?>?page=business&mode=signup">Create a customer account</a></p>
    </section>

    <!-- SIGN UP: shown when the URL has ?mode=signup -->
    <section class="card hidden" id="signupBox">
      <h1>Sign up as a Business</h1>
      <p class="sub">Create a business account in about two minutes.</p>
      <ul class="perks">
        <li>Request a rider to pick up your products</li>
        <li>Track every order until it is delivered</li>
        <li>See your full order history</li>
      </ul>
      <a class="btn btn-full" href="<?= $router ?>?page=signup">Continue to sign up form</a>
      <p class="switch">Already have an account? <a href="<?= $router ?>?page=business&mode=login">Log in</a></p>
    </section>
  </main>

  <script src="<?= $view ?>/js/business.js"></script>
</body>
</html>
