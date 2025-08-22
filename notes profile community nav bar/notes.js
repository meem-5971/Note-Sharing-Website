document.addEventListener("DOMContentLoaded", function () {

  // Global variable to store notes data
  let notesData = [];

  // Fetch and display the notes
  async function fetchNotes() {
    try {
      const res = await fetch("api/notes_list.php");
      const data = await res.json();

      if (data.ok) {
        notesData = data.notes; // Store fetched notes in a global variable
        displayNotes(notesData); // Call displayNotes to show the fetched notes
      }
    } catch (error) {
      console.error("Error fetching notes:", error);
    }
  }

  // Display notes in the grid
  function displayNotes(notes) {
    const notesListDiv = document.getElementById("notesGrid");
    notesListDiv.innerHTML = ""; // Clear previous data

    notes.forEach(note => {
      const noteDiv = document.createElement("div");
      noteDiv.classList.add("col", "note-card");

      noteDiv.innerHTML = `
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">${note.title}</h5>
            <h6 class="card-subtitle mb-2 text-muted">${note.topic}</h6>
            <p class="card-text">${note.content}</p>
            <p class="view-count">
              <i class="fa fa-eye"></i> <span class="view-number">${note.views}</span> views
            </p>

            <!-- ⭐ Star Rating -->
            <div class="note-rating" data-rating="0">
              <i class="fas fa-star" data-value="1"></i>
              <i class="fas fa-star" data-value="2"></i>
              <i class="fas fa-star" data-value="3"></i>
              <i class="fas fa-star" data-value="4"></i>
              <i class="fas fa-star" data-value="5"></i>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a href="${note.file_path}" class="btn btn-sm btn-primary" target="_blank"><i class="fas fa-eye"></i> View PDF</a>
            <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fas fa-comment"></i> Comment</a>
          </div>
        </div>
      `;
      notesListDiv.appendChild(noteDiv);
    });
  }

  // Call fetchNotes to load the notes when the page loads
  fetchNotes();

  // Search functionality
  document.getElementById("searchInput").addEventListener("input", function () {
    const searchQuery = this.value.toLowerCase();
    
    // Filter by title and topic
    const filteredNotes = notesData.filter(note => 
      note.title.toLowerCase().includes(searchQuery) || 
      note.topic.toLowerCase().includes(searchQuery)
    );
    
    displayNotes(filteredNotes); // Display filtered notes
  });

  // Filter functionality (Topic based)
  document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", function () {
      const subject = this.getAttribute("data-subject");
      const filteredNotes = notesData.filter(note => subject === "all" || note.topic.toLowerCase() === subject.toLowerCase());
      displayNotes(filteredNotes); // Display filtered notes
    });
  });

});
