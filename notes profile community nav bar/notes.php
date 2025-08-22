<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Notes - NotesShare</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="notes.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container">
    <h2 class="text-center mt-4">📚 View Notes</h2>
    <p class="text-center text-muted mb-3 auto-redirect-msg">You’ll be redirected to the homepage after viewing notes...</p>

    <!-- Floating Search Bar -->
    <div class="search-bar">
      <input type="text" class="form-control" id="searchInput" placeholder="🔍 Search notes..." />
    </div>

    <!-- Subject Filter Buttons -->
    <div class="filter-buttons text-center">
      <button class="btn btn-outline-primary btn-sm filter-btn" data-subject="all">All</button>
      <button class="btn btn-outline-secondary btn-sm filter-btn" data-subject="math">Math</button>
      <button class="btn btn-outline-secondary btn-sm filter-btn" data-subject="programming">Programming</button>
      <button class="btn btn-outline-secondary btn-sm filter-btn" data-subject="algorithm">Algorithm</button>
      <button class="btn btn-outline-secondary btn-sm filter-btn" data-subject="ds">Data Structure</button>
    </div>

    <!-- Notes Grid -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="notesGrid">
      <!-- Notes will be dynamically populated here -->
    </div>
  </div>

  <script src="notes.js"></script>
  <!-- Bootstrap + JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
