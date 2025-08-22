<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - NotesShare</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-content">
        <h1>User Profile</h1>

        <div class="profile-info">
            <img id="profile-pic" src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                 alt="Profile Picture" class="profile-pic" onclick="changeProfilePic()">
            <div>
                <h2 id="username">Loading...</h2>
                <p id="email"></p>
                <p id="bio">📚 Passionate learner and note sharer.</p>
              
            </div>
        </div>

        <h2>Your Uploaded Notes</h2>
        <div id="uploadedNotes" class="notes-list"></div>
    </div>

    <input type="file" id="file-input" accept="image/*" style="display:none">
    <script src="profile.js"></script>
</body>
</html>
