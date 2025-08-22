<?php
// session শুরু
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Head অংশ (Bootstrap + FontAwesome + Custom CSS) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="style.css">

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand" href="index.php">
      <i class="fas fa-book-open me-2"></i> Note Sharing
    </a>

    <!-- Toggle button (mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- Logged in user can access real pages -->
          <li class="nav-item"><a class="nav-link" href="community.php">Community</a></li>
          <li class="nav-item"><a class="nav-link" href="notes.php">Notes</a></li>

          <li class="nav-item"><a class="nav-link" href="upload.php">Upload</a></li>

          <!-- Profile & Logout -->
          <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="api/logout.php">Logout</a></li>

        
        <?php else: ?>
          <!-- Guest user: redirect to login -->
          <li class="nav-item"><a class="nav-link" href="login.php">Community</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Notes</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Upload</a></li>

          <!-- Login & Signup -->
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS (toggle button এর জন্য দরকার) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
