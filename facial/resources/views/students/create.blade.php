<!DOCTYPE html>
<html>
<head>
    <title>Face Capture</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; }
        video { border: 3px solid #000; border-radius: 10px; }
        input { padding: 10px; margin: 5px; width: 250px; }
        button { padding: 10px 20px; margin: 5px; cursor: pointer; }
        #preview { border: 3px solid green; border-radius: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Student Face Registration</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Enter Name" required><br>
    <input type="text" name="roll" placeholder="Enter Roll" required><br><br>

    <video id="video" width="400" height="300" autoplay playsinline></video><br>

    <button type="button" onclick="capture()">Capture Face</button><br>

    <canvas id="canvas" width="400" height="300" style="display:none"></canvas>
    <img id="preview" width="400" style="display:none"><br>

    <input type="hidden" name="face_image" id="face_image" required>

    <button type="submit" style="background:green; color:white;">Save to phpMyAdmin</button>
</form>

<script>
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            document.getElementById('video').srcObject = stream;
        })
        .catch(err => {
            alert('Camera is not turning on! Please Allow camera. Error: ' + err);
        });

    function capture() {
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, 400, 300);
        let dataUrl = canvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('face_image').value = dataUrl;
        document.getElementById('preview').src = dataUrl;
        document.getElementById('preview').style.display = 'block';
        alert('Face Captured! Now click Save to phpMyAdmin');
    }
</script>

</body>
</html>