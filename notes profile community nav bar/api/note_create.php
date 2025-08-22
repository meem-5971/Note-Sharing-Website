<?php
require_once __DIR__."/config.php";
require_once __DIR__."/utils.php";

$user_id = require_login();

$title      = $_POST["title"] ?? "";
$content    = $_POST["content"] ?? "";
$topic_id   = $_POST["topic_id"] ?? null;
$topic_name = $_POST["topic_name"] ?? null;
$quiz_json  = $_POST["quiz_json"] ?? null;

if (trim($title) === "") {
    respond(["ok"=>false, "error"=>"Missing title"], 400);
}

$conn->begin_transaction();

try {
    $resolved_topic_id = null;

    if ($topic_id !== null && preg_match('/^\d+$/', (string)$topic_id)) {
        $chk = $conn->prepare("SELECT id FROM topics WHERE id=?");
        $tid = (int)$topic_id;
        $chk->bind_param("i", $tid);
        $chk->execute();
        $r = $chk->get_result()->fetch_assoc();
        if ($r) {
            $resolved_topic_id = $tid;
        }
    }

    if ($resolved_topic_id === null && $topic_name) {
        $name = trim($topic_name);
        $q = $conn->prepare("SELECT id FROM topics WHERE name = ?");
        $q->bind_param("s", $name);
        $q->execute();
        $row = $q->get_result()->fetch_assoc();

        if ($row) {
            $resolved_topic_id = (int)$row["id"];
        } else {
            $ins = $conn->prepare("INSERT INTO topics (name, created_by) VALUES (?, ?)");
            $ins->bind_param("si", $name, $user_id);
            if (!$ins->execute()) {
                if ($conn->errno === 1062) { 
                    $q2 = $conn->prepare("SELECT id FROM topics WHERE name = ?");
                    $q2->bind_param("s", $name);
                    $q2->execute();
                    $row2 = $q2->get_result()->fetch_assoc();
                    if ($row2) {
                        $resolved_topic_id = (int)$row2["id"];
                    } else {
                        throw new Exception("Duplicate topic but cannot fetch id");
                    }
                } else {
                    throw new Exception("Failed to create topic: ".$conn->error);
                }
            } else {
                $resolved_topic_id = (int)$ins->insert_id;
            }
        }
    }

    if ($resolved_topic_id === null) {
        throw new Exception("Missing topic");
    }

    $file_path = null;
    if (!empty($_FILES["file"]) && $_FILES["file"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($_FILES["file"]["tmp_name"]);
        if ($mime !== "application/pdf") {
            throw new Exception("Only PDF files are allowed");
        }

        $maxBytes = 32 * 1024 * 1024;
        if ($_FILES["file"]["size"] > $maxBytes) {
            throw new Exception("File too large. Max 32MB.");
        }

        $uploadsDir = __DIR__ . "/../uploads";
        if (!is_writable($uploadsDir)) {
            throw new Exception("Uploads directory not writable");
        }

        $safe = uniqid("note_", true) . ".pdf";
        $dest = $uploadsDir . "/" . $safe;

        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $dest)) {
            throw new Exception("Failed to save file");
        }

        $file_path = "uploads/" . $safe;
    }

    $stmt = $conn->prepare(
        "INSERT INTO notes (user_id, topic_id, title, content, file_path) VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param("iisss", $user_id, $resolved_topic_id, $title, $content, $file_path);
    if (!$stmt->execute()) {
        throw new Exception("Failed to create note: ".$conn->error);
    }

    $note_id = (int)$stmt->insert_id;

    if ($quiz_json) {
        $data = json_decode($quiz_json, true);
        if (is_array($data)) {
            $qi = $conn->prepare("INSERT INTO quizzes (note_id, question, options_json, correct) VALUES (?,?,?,?)");
            foreach ($data as $qz) {
                $question = $qz["question"] ?? "";
                $options  = json_encode($qz["options"] ?? []);
                $correct  = $qz["correct"] ?? "";
                $qi->bind_param("isss", $note_id, $question, $options, $correct);
                if (!$qi->execute()) {
                    throw new Exception("Failed to insert quiz: ".$conn->error);
                }
            }
        }
    }

    $conn->commit();
    echo json_encode(['ok' => true, 'note_id' => $note_id]);  // Send success response
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);  // Send error response
}
?>
