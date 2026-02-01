<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../include/db.php';
check_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>GBHSS Dhilyar</title>

  <!-- jQuery -->
  <script src="../assets/js/jquery.min.js"></script>

  <!-- Bootstrap CSS -->
  <link href="../assets/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/css/all.min.css">

  <!-- Notyf -->
  <link rel="stylesheet" href="../assets/css/notyf.min.css">

  <!-- plugins:css -->
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">

  <!-- Plugin css -->
  <link rel="stylesheet" href="../assets/vendors/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.carousel.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.theme.default.min.css">

  <!-- Layout styles -->
  <link rel="stylesheet" href="../assets/css/style.css">

  <!-- Favicon -->
  <link rel="shortcut icon" href="../assets/images/favicon.png" />

  <!-- Bootstrap Bundle -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>

  <!-- Notyf -->
  <script src="../assets/js/notyf.min.js"></script>

  <!-- QR Scanner -->
  <script src="../html5-qrcode.min.js"></script>
</head>
<body>
<div class="container-scroller">

  <!-- Sidebar -->
  <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
      <h4 class="school-name">GBHSS Dhilyar</h4>
      <style>
        .school-name {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          font-weight: 600;
          font-size: 1.5rem;
          color: #ffffff;
          letter-spacing: 1px;
          border-bottom: 2px solid #0d6efd;
          display: inline-block;
          padding-bottom: 4px;
        }
      </style>
      <a class="sidebar-brand brand-logo-mini" href="../dashboard.php"><img src="../assets/images/logo-mini.svg" alt="logo" /></a>
    </div>

    <ul class="nav">
      <li class="nav-item menu-items">
        <a class="nav-link" href="../dashboard.php"><span class="menu-icon"><i class="mdi mdi-speedometer"></i></span>Dashboard</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../add_student.php"><span class="menu-icon"><i class="mdi mdi-account-plus"></i></span>Add Student</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../view_student.php"><span class="menu-icon"><i class="mdi mdi-table-large"></i></span>View Students</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../data_upload.php"><span class="menu-icon"><i class="mdi mdi-upload"></i></span>Upload Students</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../promoted.php"><span class="menu-icon"><i class="mdi mdi-book-open-page-variant"></i></span>Promote to Next Class</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../enrollment_report.php"><span class="menu-icon"><i class="fas fa-chart-bar"></i></span>Enrollment Report</a>
      </li>
      <li class="nav-item menu-items active">
        <a class="nav-link" href="attendance.php"><span class="menu-icon"><i class="mdi mdi-calendar-check"></i></span>QR Scan Attendance</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../exam_marks.php"><span class="menu-icon"><i class="mdi mdi-book-open-page-variant"></i></span>Exams & Marks</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../marksheetnew.php"><span class="menu-icon"><i class="mdi mdi-account-tie"></i></span>Generate Marksheets</a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="../id card new.php"><span class="menu-icon"><i class="mdi mdi-account-card-details"></i></span>Generate ID Cards</a>
      </li>
    </ul>
  </nav>
  <!-- Sidebar End -->

  <!-- Main -->
  <div class="container-fluid page-body-wrapper">
    <div class="main-panel">
      <div class="content-wrapper">

        <h2 class="text-center text-dark mb-4 fw-bold">Scan Student QR</h2>

        <!-- Camera Selection Dropdown -->
        <div class="text-center mb-3">
          <label for="cameraSelect" class="fw-bold">Select Camera:</label>
          <select id="cameraSelect" class="form-select w-auto d-inline-block"></select>
        </div>

        <div id="reader" style="width:100%; max-width:500px; margin:0 auto;"></div>

        <h4 class="mt-4 text-center fw-bold text-success">
          Total Present Today: <span id="count">0</span>
        </h4>

        <!-- Sounds -->
        <audio id="beep-sound" src="../assets/beep.mp3"></audio>
        <audio id="error-sound" src="../assets/error.mp3"></audio>

      </div>
    </div>
  </div>
</div>

<script>
let scanned = new Set();
let queue = [];
let processing = false;
let html5QrCode;
let currentCameraId = null;

function playSound(id) {
  document.getElementById(id).play().catch(() => {});
}
function updateCounter() {
  let c = parseInt(document.getElementById("count").innerText);
  document.getElementById("count").innerText = c + 1;
}
function processQueue() {
  if (processing || queue.length === 0) return;
  processing = true;
  let examRoll = queue.shift();

  fetch("mark_attendance.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "exam_roll=" + encodeURIComponent(examRoll)
  })
  .then(res => res.text())
  .then(res => {
    if (res.includes("success")) {
      playSound("beep-sound");
      updateCounter();
    } else {
      playSound("error-sound");
    }
  })
  .catch(() => playSound("error-sound"))
  .finally(() => {
    processing = false;
    if (queue.length > 0) processQueue();
  });
}

function onScanSuccess(decodedText) {
  let examRoll = decodedText.trim();
  if (!scanned.has(examRoll)) {
    scanned.add(examRoll);
    queue.push(examRoll);
    processQueue();
    playSound("beep-sound");
  }
}

// Camera List Init
Html5Qrcode.getCameras().then(cameras => {
  if (cameras && cameras.length) {
    let cameraSelect = document.getElementById("cameraSelect");
    cameras.forEach(cam => {
      let option = document.createElement("option");
      option.value = cam.id;
      option.text = cam.label || `Camera ${cameraSelect.length + 1}`;
      cameraSelect.appendChild(option);
    });

    currentCameraId = cameras[0].id;
    startScanner(currentCameraId);

    cameraSelect.addEventListener("change", function() {
      if (currentCameraId) {
        html5QrCode.stop().then(() => {
          currentCameraId = this.value;
          startScanner(currentCameraId);
        });
      }
    });
  }
}).catch(err => console.error("Camera error:", err));

function startScanner(cameraId) {
  html5QrCode = new Html5Qrcode("reader");
  html5QrCode.start(cameraId, { fps: 10, qrbox: 250 }, onScanSuccess)
    .catch(err => console.error("QR start error:", err));
}
</script>
</body>
</html>
