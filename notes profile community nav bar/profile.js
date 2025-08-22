document.addEventListener("DOMContentLoaded", () => {
    loadUserProfile();
    loadMyNotes();
});

// === Load logged-in user info ===
async function loadUserProfile() {
    try {
        const res = await fetch("api/me.php");
        const data = await res.json();
        if (!data.ok || !data.user) {
            alert("Please login first.");
            window.location.href = "login.php";
            return;
        }
        document.getElementById("username").textContent = data.user.username;
        document.getElementById("email").textContent = data.user.email;
    } catch (e) {
        console.error("Profile load failed", e);
    }
}

// === Load my uploaded notes ===
async function loadMyNotes(){
  const container = document.getElementById("uploadedNotes");
  if (!container) return;

  container.innerHTML = "<p>Loading...</p>";
  try {
      const res = await fetch("api/notes_list.php?mine=1");
      const data = await res.json();
      container.innerHTML = "";

      if (data.ok && data.notes.length){
          data.notes.forEach(n=>{
              const div = document.createElement("div");
              div.className = "note-item";
              div.innerHTML = `
                  <h3>${n.title}</h3>
                  <p>Topic: ${n.topic}</p>
                  <p>Author: ${n.author}</p>
                  ${n.file_path ? `<button onclick="viewPDF('${n.file_path}')">View</button>` : ""}
                  <button class="btn-delete" data-id="${n.id}">Delete</button>
              `;
              container.appendChild(div);
          });

          container.querySelectorAll(".btn-delete").forEach(b=>{
              b.addEventListener("click", async ()=>{
                  const id = b.dataset.id;
                  if (!confirm("Delete this note and its quizzes?")) return;
                  const res = await fetch("api/note_delete.php", {
                      method:"POST",
                      headers:{"Content-Type":"application/json"},
                      body: JSON.stringify({note_id:id})
                  });
                  const data = await res.json();
                  if (data.ok) loadMyNotes();
                  else alert(data.error || "Delete failed");
              });
          });

      } else {
          container.innerHTML = "<p class='text-muted'>No uploaded notes yet.</p>";
      }
  } catch (e) {
      console.error("Failed to load notes", e);
      container.innerHTML = "<p class='text-danger'>Error loading notes.</p>";
  }
}

function viewPDF(path){
    window.open(path, "_blank");
}
