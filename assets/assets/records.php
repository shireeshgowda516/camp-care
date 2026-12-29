<?php
require_once "db.php";

$search = trim($_GET["q"] ?? "");
if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("
        SELECT * FROM registrations
        WHERE full_name LIKE ? OR token_id LIKE ? OR screenings LIKE ? OR city LIKE ?
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM registrations ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registry | CarePulse Medical Camp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <nav class="navbar bg-white border-bottom py-3">
    <div class="container" style="max-width: 1120px;">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="index.php">
        <span class="navbar-brand-mark">+</span>
        <span>CarePulse</span>
      </a>
      <a href="index.php" class="btn btn-accent btn-sm px-3 py-2">+ New Registration</a>
    </div>
  </nav>

  <main class="container py-5" style="max-width: 1120px;">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <p class="hero-eyebrow mb-1">Database Records</p>
        <h1 class="h3 fw-semibold mb-0">Registered Patients</h1>
      </div>
      <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search name, token, screening..." value="<?php echo htmlspecialchars($search); ?>" style="min-width: 240px;" />
        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Search</button>
      </form>
    </div>

    <div class="card-shell p-3 p-md-4">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr class="text-muted small text-uppercase">
              <th>Token</th>
              <th>Patient</th>
              <th>Blood</th>
              <th>Slot</th>
              <th>Screenings</th>
              <th>Document</th>
              <th>Registered</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><span class="fw-semibold" style="color: var(--accent);"><?php echo htmlspecialchars($row["token_id"]); ?></span></td>
                  <td>
                    <div class="fw-medium"><?php echo htmlspecialchars($row["full_name"]); ?></div>
                    <div class="small text-muted"><?php echo $row["age"] . " yrs · " . htmlspecialchars($row["gender"]) . " · " . htmlspecialchars($row["phone"]); ?></div>
                  </td>
                  <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row["blood_group"]); ?></span></td>
                  <td class="small"><?php echo htmlspecialchars($row["camp_slot"]); ?></td>
                  <td class="small" style="max-width: 240px;"><?php echo htmlspecialchars($row["screenings"]); ?></td>
                  <td class="small">
                    <?php if (!empty($row["doc_path"])): ?>
                      <a href="<?php echo htmlspecialchars($row["doc_path"]); ?>" target="_blank" style="color: var(--accent);">View file ↗</a>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                  <td class="small text-muted"><?php echo date("d M Y, h:i A", strtotime($row["created_at"])); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No registrations found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
