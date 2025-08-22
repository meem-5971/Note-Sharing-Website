<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Upload Notes</title>
  <link rel="stylesheet" href="upload.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
  <?php include 'navbar.php'; ?>
   <div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 56px);">

  <div class="upload-box">
    <h2 class="mb-4 text-center">📤 Upload Your Notes</h2>

    <form id="uploadForm" method="post" action="api/note_create.php" enctype="multipart/form-data">
      <!-- Subject Select -->
      <div class="mb-3">
        <label for="subject" class="form-label">Select Subject</label>
        <select class="form-select" id="subject" required>
          <option value="" disabled selected>Select a subject</option>
         
          <option value="add-course">➕ Add Courses</option>
        </select>
      </div>

      <!-- New Course Input -->
      <div id="newCourseField" class="mt-3 d-none">
        <input type="text" id="newCourseInput" class="form-control mb-2" placeholder="Type a new course name">
        <button type="button" class="btn btn-success btn-sm" id="addNewCourse">Add Course</button>
      </div>

      <!-- Note Title -->
      <div class="mb-3">
        <label for="title" class="form-label">Note Title</label>
        <input type="text" class="form-control" id="title" required />
      </div>

      <!-- PDF File -->
      <div class="mb-3">
        <label for="file" class="form-label">Select PDF File</label>
         <input id="file" name="file" type="file" accept="application/pdf" />
      </div>

    

      <!-- Upload Button -->
      <button type="submit" class="btn btn-primary mt-3">📤 Submit All</button>
    </form>
  </div>
   </div>

  <script src="upload.js"></script>
</body>
</html>
