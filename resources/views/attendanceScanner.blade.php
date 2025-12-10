<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Attendance Scan</title>
<link href="{{ asset('styles/scanner.css') }}" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body>

<div class="d-flex justify-content-center mt-3">
    <a class="btn btn-primary px-4 py-2" href = "{{ route('login') }}">Admin</a>
</div>

<h1>Scan QR Code</h1>

<div id="reader"></div>
<div id="result"></div>

<script>
function showResult(message, success, duration = 3000) {
    const resultEl = document.getElementById('result');
    resultEl.innerText = message;
    resultEl.style.color = success ? 'green' : 'red';
    
    // Clear the message after duration
    setTimeout(() => {
        resultEl.innerText = '';
    }, duration);
}

function sendToServer(userId) {
    const url = `/attendance/scan?user_id=${encodeURIComponent(userId)}`;

    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error(`Server error: ${res.status}`);
            return res.text();
        })
        .then(message => {
            showResult(message, true);
            // Restart scanning for the next QR code
            startCamera();
        })
        .catch(err => {
            showResult(`Error: ${err.message}`, false);
            startCamera();
        });
}

const html5QrCode = new Html5Qrcode("reader");
const config = { fps: 10, qrbox: 250 };

// Prevent duplicate scans for the same code
let lastScanned = null;

const qrCodeSuccessCallback = (decodedText, decodedResult) => {
    if (decodedText === lastScanned) return; // avoid instant repeat
    lastScanned = decodedText;

    html5QrCode.stop().then(() => {
        console.log("Camera stopped after scan.");
        let userId = decodedText.replace(/^user_/, '');
        sendToServer(userId);

        // Reset lastScanned so same code can be scanned again after 3 seconds
        setTimeout(() => {
            lastScanned = null;
            startCamera();
        }, 3000);
    }).catch(err => console.error("Failed to stop camera", err));
};


function startCamera() {
    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length) {
            const cameraId = cameras[0].id;
            html5QrCode.start(cameraId, config, qrCodeSuccessCallback)
                .catch(err => showResult("Failed to start camera", false));
        } else {
            showResult("No camera found", false);
        }
    }).catch(err => showResult("Error accessing cameras", false));
}

// Start scanning on page load
startCamera();
</script>

</body>
</html>
