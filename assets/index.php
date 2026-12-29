<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CarePulse | Medical Camp Registration</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top py-3">
    <div class="container" style="max-width: 960px;">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="index.php">
        <span class="navbar-brand-mark">+</span>
        <span>CarePulse</span>
      </a>
      <div class="d-flex align-items-center gap-3">
        <span class="text-muted small d-none d-sm-inline">HEALTH CAMP · 2026</span>
        <a href="records.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">View Registry</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="container py-5 text-center" style="max-width: 780px;">
    <p class="hero-eyebrow mb-3">Community Wellness Initiative</p>
    <h1 class="hero-title mb-3">Get ready for a <em>healthier tomorrow.</em></h1>
    <p class="text-muted fs-5 mb-4">
      Register for the annual free medical screening camp. Share your details, select checkups, and upload prior reports for faster triage.
    </p>
    <div class="d-flex justify-content-center gap-4 text-muted small">
      <span>✦ Free General &amp; Specialist Screening</span>
      <span>↗ Instant Token Receipt</span>
    </div>
  </header>

  <!-- Registration Form Card -->
  <main class="container pb-5" style="max-width: 900px;">
    <div class="card-shell p-4 p-md-5">
      <div class="d-flex flex-wrap justify-content-between align-items-end pb-4 border-bottom gap-2">
        <div>
          <p class="hero-eyebrow mb-1">Patient Application</p>
          <h2 class="h3 fw-semibold mb-1">Medical camp registration</h2>
          <p class="text-muted small mb-0">Complete all required fields to reserve your screening token. * Required fields</p>
        </div>
      </div>

      <form id="campForm" action="submit.php" method="POST" enctype="multipart/form-data" novalidate>
        <!-- Section 01 -->
        <div class="section-block">
          <div class="d-flex align-items-baseline gap-3 mb-3">
            <span class="step-num">01</span>
            <div>
              <h3 class="h5 fw-semibold mb-0">About you</h3>
              <p class="text-muted small mb-0">Basic patient identification and contact details.</p>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="full_name" class="form-label fw-medium">Full name *</label>
              <input type="text" class="form-control" id="full_name" name="full_name" placeholder="e.g. Tejas R Reddy" required />
              <div class="error-msg" id="err_full_name">Please enter your full name.</div>
            </div>
            <div class="col-md-3">
              <label for="age" class="form-label fw-medium">Age *</label>
              <input type="number" class="form-control" id="age" name="age" min="1" max="120" placeholder="e.g. 20" required />
              <div class="error-msg" id="err_age">Enter age between 1 and 120.</div>
            </div>
            <div class="col-md-3">
              <label for="gender" class="form-label fw-medium">Gender *</label>
              <select class="form-select" id="gender" name="gender" required>
                <option value="">Choose...</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
              <div class="error-msg" id="err_gender">Select gender.</div>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label fw-medium">Email address *</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required />
              <div class="error-msg" id="err_email">Enter a valid email address.</div>
            </div>
            <div class="col-md-6">
              <label for="phone" class="form-label fw-medium">Phone number *</label>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit mobile number" required />
              <div class="error-msg" id="err_phone">Enter a valid 10-digit phone number.</div>
            </div>
          </div>
        </div>

        <!-- Section 02 -->
        <div class="section-block">
          <div class="d-flex align-items-baseline gap-3 mb-3">
            <span class="step-num">02</span>
            <div>
              <h3 class="h5 fw-semibold mb-0">Health &amp; slot details</h3>
              <p class="text-muted small mb-0">Help our medical volunteers prepare for your visit.</p>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label for="blood_group" class="form-label fw-medium">Blood group *</label>
              <select class="form-select" id="blood_group" name="blood_group" required>
                <option value="">Choose blood group</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="Unknown">Not Sure</option>
              </select>
              <div class="error-msg" id="err_blood_group">Please select a blood group.</div>
            </div>
            <div class="col-md-4">
              <label for="camp_slot" class="form-label fw-medium">Preferred time slot *</label>
              <select class="form-select" id="camp_slot" name="camp_slot" required>
                <option value="">Choose a slot</option>
                <option value="Morning (8:30 AM - 11:00 AM)">Morning (8:30 AM – 11:00 AM)</option>
                <option value="Midday (11:00 AM - 1:30 PM)">Midday (11:00 AM – 1:30 PM)</option>
                <option value="Afternoon (2:30 PM - 5:00 PM)">Afternoon (2:30 PM – 5:00 PM)</option>
              </select>
              <div class="error-msg" id="err_camp_slot">Please select a time slot.</div>
            </div>
            <div class="col-md-4">
              <label for="city" class="form-label fw-medium">City / Area *</label>
              <input type="text" class="form-control" id="city" name="city" placeholder="e.g. Bengaluru" required />
              <div class="error-msg" id="err_city">Please enter your city or area.</div>
            </div>
          </div>
        </div>

        <!-- Section 03 -->
        <div class="section-block">
          <div class="d-flex align-items-baseline gap-3 mb-3">
            <span class="step-num">03</span>
            <div>
              <h3 class="h5 fw-semibold mb-0">Screenings needed</h3>
              <p class="text-muted small mb-0">Select at least one checkup station you would like to visit. *</p>
            </div>
          </div>

          <div class="pill-grid mb-2">
            <div class="pill-option">
              <input type="checkbox" id="chk_bp" name="screenings[]" value="Blood Pressure & Sugar" />
              <label for="chk_bp">Blood Pressure &amp; Sugar</label>
            </div>
            <div class="pill-option">
              <input type="checkbox" id="chk_eye" name="screenings[]" value="Eye Checkup" />
              <label for="chk_eye">Eye Checkup</label>
            </div>
            <div class="pill-option">
              <input type="checkbox" id="chk_dental" name="screenings[]" value="Dental Screening" />
              <label for="chk_dental">Dental Screening</label>
            </div>
            <div class="pill-option">
              <input type="checkbox" id="chk_ecg" name="screenings[]" value="Cardiac & ECG" />
              <label for="chk_ecg">Cardiac &amp; ECG</label>
            </div>
            <div class="pill-option">
              <input type="checkbox" id="chk_general" name="screenings[]" value="General Physician" />
              <label for="chk_general">General Physician</label>
            </div>
            <div class="pill-option">
              <input type="checkbox" id="chk_other" name="screenings[]" value="Other" />
              <label for="chk_other">Other</label>
            </div>
          </div>
          <div class="error-msg" id="err_screenings">Please select at least one screening service.</div>

          <div id="otherConcernWrap" class="mt-3" style="display:none;">
            <label for="other_concern" class="form-label fw-medium">Specify other health concern *</label>
            <input type="text" class="form-control" id="other_concern" name="other_concern" placeholder="e.g. ENT consultation, skin check" />
            <div class="error-msg" id="err_other_concern">Please describe the screening you need.</div>
          </div>

          <div class="mt-3">
            <div class="d-flex justify-content-between">
              <label for="medical_notes" class="form-label fw-medium">Allergies or existing conditions (optional)</label>
              <span class="text-muted small"><span id="charCount">0</span> / 500</span>
            </div>
            <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" maxlength="500" placeholder="List any current medications, allergies, or symptoms..."></textarea>
          </div>
        </div>

        <!-- Section 04 -->
        <div class="section-block">
          <div class="d-flex align-items-baseline gap-3 mb-3">
            <span class="step-num">04</span>
            <div>
              <h3 class="h5 fw-semibold mb-0">Attach ID or prior report</h3>
              <p class="text-muted small mb-0">PDF, JPG, or PNG file — maximum size 2 MB.</p>
            </div>
          </div>

          <div class="dropzone" id="dropzone">
            <div class="fw-semibold mb-1">↑ Choose your file or drag it here</div>
            <div class="text-muted small mb-2" id="fileStatus">PDF, JPG, or PNG (max 2 MB)</div>
            <input type="file" id="medical_doc" name="medical_doc" accept=".pdf,.jpg,.jpeg,.png" class="d-none" />
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" id="browseBtn">Browse files</button>
          </div>
          <div class="error-msg" id="err_doc">Please upload a valid PDF, JPG, or PNG file under 2 MB.</div>

          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required />
            <label class="form-check-label small" for="consent">
              I confirm that the information above is accurate and consent to share it with the medical camp organizers. *
            </label>
            <div class="error-msg" id="err_consent">Please confirm before submitting.</div>
          </div>
        </div>

        <!-- Submit Row -->
        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 gap-3">
          <span class="text-muted small">Your registration token will be generated immediately.</span>
          <button type="submit" class="btn btn-accent">Submit registration ↗</button>
        </div>
      </form>
    </div>
  </main>

  <footer class="text-center text-muted small py-4 border-top bg-white">
    <strong>CarePulse</strong> · Community Medical Camp Registration · 2026
  </footer>

  <!-- jQuery & Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/app.js"></script>
</body>
</html>
