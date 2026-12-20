let classEnd = false;
let faceCaptured = false;

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const status = document.getElementById('status');

// 1. Load Model
async function loadModel() {
  await faceapi.nets.tinyFaceDetector.loadFromUri('./assets');
  status.innerText = "Model Loaded - Now Click Camera On";
}
loadModel();

// 2. Camera On
async function startCamera() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = stream;
    status.innerText = "Camera On - Show Your Face";
    video.onloadedmetadata = () => {
      detectFace();
    };
  } catch (e) {
    alert("Please Allow Camera!");
  }
}

// 3. Green Box Only
async function detectFace() {
  const displaySize = { width: 640, height: 480 };
  faceapi.matchDimensions(canvas, displaySize);

  setInterval(async () => {
    if (video.readyState !== 4) return;

    const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions());
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, 640, 480);

    if (detection) {
      const resized = faceapi.resizeResults(detection, displaySize);
      const box = resized.box;

      // GREEN BOX
      ctx.strokeStyle = "#00FF00";
      ctx.lineWidth = 5;
      ctx.strokeRect(box.x, box.y, box.width, box.height);
      ctx.fillStyle = "#00FF00";
      ctx.font = "bold 20px Arial";
      ctx.fillText("Face Detected", box.x, box.y - 10);
      status.innerText = "Face Detected - Green Box Showing";
    } else {
      status.innerText = "No Face Found - Please Show Your Face";
    }
  }, 100);
}

// 4. Click Photo
function clickPhoto() {
  if (!video.srcObject) {
    alert("First Click Camera On!");
    return;
  }

  const tempCanvas = document.createElement('canvas');
  tempCanvas.width = video.videoWidth;
  tempCanvas.height = video.videoHeight;
  tempCanvas.getContext('2d').drawImage(video, 0, 0);

  const img = document.getElementById('capturedImg');
  img.src = tempCanvas.toDataURL('image/png');
  img.style.display = "block";

  faceCaptured = true;
  status.innerText = "Face Capture Done";
  document.getElementById('result').innerText = "Face Captured - Student Identified - Class Not Ended, Still Going To Movie!";

  if (classEnd === false && faceCaptured === true) {
    document.getElementById('movieBtn').style.display = "inline-block";
  }
}

// 5. Go To Movie
function goMovie() {
  alert("Going to Watch Movie in Middle of Class!");
  window.location.href = "https://www.youtube.com";
}