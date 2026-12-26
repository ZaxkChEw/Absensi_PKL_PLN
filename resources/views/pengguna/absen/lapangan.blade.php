<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Lapangan User</title>
    <link rel="stylesheet" href="{{ asset('css/stylePengguna.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="bgg">

    <h1 class="h">Absen Lapangan</h1>
    <div class="camera-box">
        <video id="video" autoplay playsinline></video>
        <canvas id="canvas" style="display:none;"></canvas>
    </div>
    <div id="preview-info" style="text-align:center; margin-top:5px; font-size:14px; color:#000;"></div>
    <div style="text-align:center; margin-top:10px;">
        <button type="button" class="bbt"><a href="{{ url('/absen') }}" class="kmb">Kembali</a></button>
        <button type="button" class="bbt" id="btnCapture">Ambil foto</button>
        <button type="button" class="bbt" id="btnRetake" style="display:none;">Ulangi foto</button>
        <button type="button" class="bbt" id="btnUpload" style="display:none;">Upload</button>
    </div>

    <form id="formAbsen" method="POST" action="{{ route('pengguna.absen.lapangan.store') }}">
        @csrf
        <input type="hidden" name="foto" id="fotoInput">
        <input type="hidden" name="lokasi" id="lokasiInput">
    </form>

    <script>
        const video = document.getElementById("video");
        const canvas = document.getElementById("canvas");
        const btnCapture = document.getElementById("btnCapture");
        const btnRetake = document.getElementById("btnRetake");
        const btnUpload = document.getElementById("btnUpload");
        const fotoInput = document.getElementById("fotoInput");
        const lokasiInput = document.getElementById("lokasiInput");
        const previewInfo = document.getElementById("preview-info");
        const formAbsen = document.getElementById("formAbsen");

        navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" }, audio: false })
            .then(stream => { video.srcObject = stream; })
            .catch(err => { alert("Kamera tidak bisa diakses: " + err); });

        function getLocation(callback) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(pos => {
                    callback(pos.coords.latitude.toFixed(5) + ", " + pos.coords.longitude.toFixed(5));
                }, () => { callback("Lokasi tidak tersedia"); });
            } else { callback("Lokasi tidak didukung"); }
        }

        btnCapture.onclick = () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext("2d");
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            video.style.display = "none";
            canvas.style.display = "block";

            const now = new Date();
            const jam = now.toLocaleTimeString("id-ID");
            const tanggal = now.toLocaleDateString("id-ID");

            getLocation(lokasi => {
                previewInfo.innerHTML = 
                `
                    <p><b>Tanggal:</b> ${tanggal}</p>
                    <p><b>Jam:</b> ${jam}</p>
                    <p><b>Lokasi:</b> ${lokasi}</p>
                `;
                fotoInput.value = canvas.toDataURL("image/png");
                lokasiInput.value = lokasi;
            });

            btnCapture.style.display = "none";
            btnRetake.style.display = "inline-block";
            btnUpload.style.display = "inline-block";
        };

        btnRetake.onclick = () => {
            canvas.style.display = "none";
            video.style.display = "block";
            previewInfo.innerHTML = "";

            btnCapture.style.display = "inline-block";
            btnRetake.style.display = "none";
            btnUpload.style.display = "none";
        };

        btnUpload.onclick = () => {
            formAbsen.submit();
        };
    </script>
</body>
</html>