document.addEventListener("DOMContentLoaded", () => {
  console.log("upload.js loaded"); // debug

  // Show new course field when "Add More Courses" is selected
  const subjectSel = document.getElementById("subject");
  const newCourseField = document.getElementById("newCourseField");
  subjectSel.addEventListener("change", function () {
    newCourseField.classList.toggle("d-none", this.value !== "add-course");
  });

  // Add new course dynamically (instant server add)
  const addNewCourseBtn = document.getElementById("addNewCourse");
  if (addNewCourseBtn) {
    addNewCourseBtn.addEventListener("click", async function () {
      const input = document.getElementById("newCourseInput");
      const name = (input.value || "").trim();
      if (!name) { alert("Enter a course name"); return; }

      try {
        const resp = await fetch("api/topic_create.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({ name })
        });
        const data = await resp.json();
        if (!data.ok || !data.topic) {
          alert(data.error || "Failed to add course");
          return;
        }

        // add the new topic with id as value
        const opt = document.createElement("option");
        opt.value = String(data.topic.id);
        opt.textContent = data.topic.name;
        subjectSel.appendChild(opt);
        subjectSel.value = String(data.topic.id);

        // reset UI
        input.value = "";
        newCourseField.classList.add("d-none");
        alert("✅ Course added");
      } catch (e) {
        console.error(e);
        alert("Network error while adding course");
      }
    });
  }

  // Save form data before submitting
  const form = document.getElementById("uploadForm");
  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const title = document.getElementById("title").value.trim();
    const file = document.getElementById("file").files[0] || null;
    const contentEl = document.getElementById("content");
    const content = contentEl ? contentEl.value : "";

    if (!title) { alert("Please enter a title"); return; }

    // Decide topic_id vs topic_name
    let topic_id = null, topic_name = null;
    if (/^\d+$/.test(subjectSel.value)) {
      // value is numeric id (from topic_create response)
      topic_id = subjectSel.value;
    } else if (subjectSel.value === "add-course") {
      const v = (document.getElementById("newCourseInput").value || "").trim();
      if (!v) { alert("Enter a course name or pick an existing one"); return; }
      topic_name = v;
    } else {
      topic_name = subjectSel.value.trim();
    }

    const formData = new FormData();
    formData.append("title", title);
    formData.append("content", content);
    if (topic_id) formData.append("topic_id", topic_id);
    else formData.append("topic_name", topic_name);
    if (file) formData.append("file", file);

    // 🔍 debug: check what is being sent
    for (const [k, v] of formData.entries()) console.log("FD:", k, v);

    try {
      const res = await fetch("api/note_create.php", { method: "POST", body: formData });
      const data = await res.json();
      console.log("response:", data);
      if (data.ok) {
        alert("✅ Notes submitted successfully!");
        window.location.href = "profile.php";
      } else {
        alert(data.error || "Upload failed");
      }
    } catch (err) {
      console.error(err);
      alert("Network error");
    }
  });
});
