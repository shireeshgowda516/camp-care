<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 1. Collect & sanitize inputs
$full_name     = trim($_POST["full_name"] ?? "");
$age           = intval($_POST["age"] ?? 0);
$gender        = trim($_POST["gender"] ?? "");
$email         = trim($_POST["email"] ?? "");
$phone         = preg_replace('/\D/', '', $_POST["phone"] ?? "");
$blood_group   = trim($_POST["blood_group"] ?? "");
$camp_slot     = trim($_POST["camp_slot"] ?? "");
$city          = trim($_POST["city"] ?? "");
$other_concern = trim($_POST["other_concern"] ?? "");
$medical_notes = trim($_POST["medical_notes"] ?? "");
$screeningsArr = $_POST["screenings"] ?? [];

// 2. Server-side validation
$errors = [];
if ($full_name === "") $errors[] = "Full name is required.";
if ($age < 1 || $age > 120) $errors[] = "Age must be between 1 and 120.";
if ($gender === "") $errors[] = "Gender is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
if (strlen($phone) !== 10) $errors[] = "Valid 10-digit phone number is required.";
if ($blood_group === "") $errors[] = "Blood group is required.";
if ($camp_slot === "") $errors[] = "Time slot is required.";
if ($city === "") $errors[] = "City is required.";
if (!is_array($screeningsArr) || count($screeningsArr) === 0) {
    $errors[] = "Select at least one screening service.";
}

// Combine multiple checkboxes into a comma-separated string
$screenings = implode(", ", array_map("trim", $screeningsArr));

// 3. Handle file upload
$doc_path = "";
$doc_original_name = "";

if (isset($_FILES["medical_doc"]) && $_FILES["medical_doc"]["error"] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileTmp  = $_FILES["medical_doc"]["tmp_name"];
    $fileName = basename($_FILES["medical_doc"]["name"]);
    $fileSize = $_FILES["medical_doc"]["size"];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed  = ["pdf", "jpg", "jpeg", "png"];

    if (!in_array($fileExt, $allowed)) {
        $errors[] = "Only PDF, JPG, and PNG files are allowed.";
    } elseif ($fileSize > 2 * 1024 * 1024) {
        $errors[] = "Uploaded file must be 2 MB or smaller.";
    } else {
        $uniqueName = "doc_" . time() . "_" . rand(1000, 9999) . "." . $fileExt;
        $targetPath = $uploadDir . $uniqueName;
        if (move_uploaded_file($fileTmp, $targetPath)) {
            $doc_path = $targetPath;
            $doc_original_name = $fileName;
        } else {
            $errors[] = "Failed to save uploaded file.";
        }
    }
}

if (!empty($errors)) {
    echo "<h3>Submission Errors:</h3><ul>";
    foreach ($errors as $err) {
        echo "<li>" . htmlspecialchars($err) . "</li>";
    }
    echo "</ul><a href='index.php'>Go back</a>";
    exit;
}

// 4. Generate unique token ID
$token_id = "CP-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));

// 5. Insert into MySQL using prepared statement
$stmt = $conn->prepare("
    INSERT INTO registrations
    (token_id, full_name, age, gender, phone, email, blood_group, city, camp_slot, screenings, other_concern, medical_notes, doc_path, doc_original_name)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssisssssssssss",
    $token_id, $full_name, $age, $gender, $phone, $email,
    $blood_group, $city, $camp_slot, $screenings,
    $other_concern, $medical_notes, $doc_path, $doc_original_name
);

if (!$stmt->execute()) {
    die("Error saving registration: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Confirmed | CarePulse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <nav class="navbar bg-white border-bottom py-3">
    <div class="container" style="max-width: 900px;">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="index.php">
        <span class="navbar-brand-mark">+</span>
        <span>CarePulse</span>
      </a>
      <a href="records.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">View Registry</a>
    </div>
  </nav>

  <main class="container py-5" style="max-width: 780px;">
    <div class="card-shell p-4 p-md-5">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom">
        <div>
          <span class="badge rounded-pill text-bg-success mb-2">Registration Confirmed</span>
          <h1 class="h2 fw-semibold mb-1">You're booked, <?php echo htmlspecialchars($full_name); ?>.</h1>
          <p class="text-muted mb-0">Present this token number at the reception desk on camp day.</p>
        </div>
        <div class="text-md-end">
          <div class="small text-muted">TOKEN ID</div>
          <div class="fs-4 fw-bold" style="color: var(--accent);"><?php echo htmlspecialchars($token_id); ?></div>
        </div>
      </div>

      <div class="row g-3 py-4 border-bottom">
        <div class="col-sm-6">
          <div class="small text-muted">Age / Gender</div>
          <div class="fw-medium"><?php echo $age . " yrs · " . htmlspecialchars($gender); ?></div>
        </div>
        <div class="col-sm-6">
          <div class="small text-muted">Blood Group</div>
          <div class="fw-medium"><?php echo htmlspecialchars($blood_group); ?></div>
        </div>
        <div class="col-sm-6">
          <div class="small text-muted">Contact</div>
          <div class="fw-medium"><?php echo htmlspecialchars($phone); ?> · <?php echo htmlspecialchars($email); ?></div>
        </div>
        <div class="col-sm-6">
          <div class="small text-muted">City / Area</div>
          <div class="fw-medium"><?php echo htmlspecialchars($city); ?></div>
        </div>
        <div class="col-12">
          <div class="small text-muted">Selected Time Slot</div>
          <div class="fw-medium"><?php echo htmlspecialchars($camp_slot); ?></div>
        </div>
        <div class="col-12">
          <div class="small text-muted">Screenings Selected</div>
          <div class="mt-1 d-flex flex-wrap gap-2">
            <?php foreach ($screeningsArr as $s): ?>
              <span class="badge rounded-pill border text-dark bg-light px-3 py-2 fw-medium">
                <?php echo htmlspecialchars($s); ?>
              </span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php if ($other_concern !== ""): ?>
          <div class="col-12">
            <div class="small text-muted">Other Concern</div>
            <div class="fw-medium"><?php echo htmlspecialchars($other_concern); ?></div>
          </div>
        <?php endif; ?>
        <?php if ($medical_notes !== ""): ?>
          <div class="col-12">
            <div class="small text-muted">Notes / Allergies</div>
            <div class="fw-medium"><?php echo nl2br(htmlspecialchars($medical_notes)); ?></div>
          </div>
        <?php endif; ?>
        <div class="col-12">
          <div class="small text-muted">Uploaded Document</div>
          <?php if ($doc_path !== ""): ?>
            <a href="<?php echo htmlspecialchars($doc_path); ?>" target="_blank" class="fw-medium" style="color: var(--accent);">
              View <?php echo htmlspecialchars($doc_original_name); ?> ↗
            </a>
          <?php else: ?>
            <div class="text-muted">None uploaded</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-2">
        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Register another patient</a>
        <div class="d-flex gap-2">
          <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4">Print Token</button>
          <a href="records.php" class="btn btn-accent">View All Records →</a>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
