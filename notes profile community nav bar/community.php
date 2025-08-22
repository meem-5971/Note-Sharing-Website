<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Community - NotesShare</title>
  <link rel="stylesheet" href="community.css" />
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="community-container">
    <h1>Community</h1>
    <p class="sub">Share updates, ask questions, and comment. Guests can view only.</p>

    <div id="postBox" class="post-box" style="display:none;">
      <textarea id="postContent" placeholder="Write something..."></textarea>
      <button id="postSubmit">Post</button>
    </div>

    <div id="loginHint" class="hint" style="display:none;">
      <p>Please <a href="login.php">log in</a> to create posts and comments.</p>
    </div>

    <div id="posts" class="posts"></div>
  </div>

  <script src="community.js"></script>
</body>
</html>
