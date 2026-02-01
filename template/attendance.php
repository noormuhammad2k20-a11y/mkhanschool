<?php
include 'include/db.php';
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Attendance</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<style>
body { background:#f0f0f0; }
.qr-reader-wrapper {
    position: relative;
    width: 100%;
    max-width: 500px;
    margin: 20px auto;
    aspect-ratio: 1/1;
    border: 3px solid #00cc66;
    border-radius: 10px;
}
</style>
</head>
<body>
<div class="container text-center py-4">
    <h2 class="mb-4">Scan Student QR</h2>

    <!-- Camera Selector -->
    <div class="mb-3">
        <label class="fw-bold me-2">Choose Camera:</label>
        <select id="cameraSelect" class="form-select w-auto d-inline-block"></select>
        <button id="startBtn" class="btn btn-success btn-sm ms-2">Start</button>
        <button id="stopBtn" class="btn btn-danger btn-sm ms-2">Stop</button>
    </div>

    <!-- QR Reader -->
    <div id="reader" class="qr-reader-wrapper"></div>

    <h4 class="mt-4 fw-bold text-success">
        Total Present Today: <span id="count">0</span>
    </h4>

    <!-- Sounds -->
    <audio id="beep-sound" src="assets/beep.mp3"></audio>
    <audio id="error-sound" src="assets/error.mp3"></audio>
</div>

<script src="html5-qrcode.min.js"></script>
<script>
let scanned = new Set();
let queue = [];
let processing = false;
let html5QrCode;
let currentCameraId = null;

// Play sound
function playSound(id){ document.getElementById(id).play().catch(()=>{}); }

// Update counter
function updateCounter(){ 
    let c=parseInt(document.getElementById("count").innerText); 
    document.getElementById("count").innerText = c+1; 
}

// Process queue as fast as possible
async function processQueue(){
    if(processing || queue.length===0) return;
    processing = true;

    while(queue.length > 0){
        let examRoll = queue.shift();
        try {
            let res = await fetch("mark_attendance.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "exam_roll=" + encodeURIComponent(examRoll)
            });
            let data = await res.json();

            if(data.status==="success"){
                playSound("beep-sound");
                updateCounter();
                console.log(`${data.name} marked present ✅`);
            } else if(data.status==="already_marked"){
                console.log("Already marked: "+data.name);
            } else if(data.status==="not_found"){
                playSound("error-sound");
                console.warn("Student not found: "+data.name);
            } else {
                playSound("error-sound");
            }
        } catch(e){
            playSound("error-sound");
            console.error("Network error:", e);
        }
    }

    processing = false;
}

// Handle QR scan success
function onScanSuccess(decodedText){
    let data;
    try { data = JSON.parse(decodedText); } 
    catch(e){ 
        console.log("Invalid QR code:", decodedText);
        playSound("error-sound"); 
        return;
    }

    if(!data.studentId){
        console.log("QR code missing studentId:", data);
        playSound("error-sound");
        return;
    }

    let examRoll = data.studentId.trim();
    if(!scanned.has(examRoll)){
        scanned.add(examRoll);
        queue.push(examRoll);
        processQueue(); // immediately process
    }
}

// Initialize QR
html5QrCode = new Html5Qrcode("reader");

Html5Qrcode.getCameras().then(cameras=>{
    if(cameras && cameras.length){
        let select=document.getElementById("cameraSelect");
        cameras.forEach((cam,i)=>{
            let option=document.createElement("option");
            option.value=cam.id;
            option.text=cam.label || `Camera ${i+1}`;
            select.appendChild(option);
        });
        currentCameraId=cameras[0].id;
        select.value=currentCameraId;
        select.addEventListener("change",function(){ currentCameraId=this.value; });
    }
}).catch(err=>console.error("Camera fetch error:", err));

document.getElementById("startBtn").addEventListener("click",()=>{
    if(currentCameraId){
        // Increase FPS for ultra fast scanning
        html5QrCode.start(currentCameraId, { fps: 30, qrbox: 250 }, onScanSuccess)
        .catch(err=>console.error("Start error:", err));
    }
});

document.getElementById("stopBtn").addEventListener("click",()=>{
    html5QrCode.stop().then(()=>console.log("Stopped")).catch(err=>console.error("Stop error:", err));
});
</script>
</body>
</html>
