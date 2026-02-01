<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'include/db.php';
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>QR Attendance</title>

  <!-- Bootstrap CSS -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="content-wrapper py-4" style="background-color:#e0e0e0; min-height:100vh;">
    <div class="container">
        <h2 class="text-center text-dark mb-4 fw-bold">Scan Student QR</h2>

        <div id="reader" style="width:100%; max-width:500px; margin:0 auto;"></div>

        <h4 class="mt-4 text-center fw-bold text-success">
            Total Present Today: <span id="count">0</span>
        </h4>

        <!-- Success & Error Sounds -->
        <audio id="beep-sound" src="assets/beep.mp3"></audio>
        <audio id="error-sound" src="assets/error.mp3"></audio>
    </div>
</div>

<!-- Scripts -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="html5-qrcode.min.js"></script>
<script>
let scanned = new Set();
let queue = [];
let processing = false;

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

    fetch("am.php", {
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

        // Instant feedback
        playSound("beep-sound");
    }
}

const html5QrCode = new Html5Qrcode("reader");
Html5Qrcode.getCameras().then(cameras => {
    if (cameras && cameras.length) {
        // ✅ Back camera (last in list)
        let backCamera = cameras[cameras.length - 1].id;

        html5QrCode.start(
            backCamera,
            { fps: 10, qrbox: 250 },
            onScanSuccess
        );
    }
})
.catch(err => console.error("Camera error:", err));
</script>
</body>
</html>
