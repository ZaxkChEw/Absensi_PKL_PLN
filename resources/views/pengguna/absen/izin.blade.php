<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen Izin User</title>
    <link rel="stylesheet" href="{{ asset('css/stylePengguna.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('image/favicon.jpg') }}">
</head>
<body class="bgg">

    <h1 class="h">Absen Izin</h1>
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

    <form id="formAbsen" method="POST" enctype="multipart/form-data" action="{{ route('pengguna.absen.izin.store') }}">
        @csrf
        <input type="hidden" name="foto" id="fotoInput">
        <input type="hidden" name="lokasi" id="lokasiInput">

        <div class="izin-box">
            <label><input type="radio" name="keterangan" value="sakit" required> Sakit</label>
            <label><input type="radio" name="keterangan" value="keperluan" required> Keperluan</label>
            <label><input type="radio" name="keterangan" value="dokumen" required> Dokumen</label><br>

            <textarea name="keterangan_detail" id="keterangan_detail" placeholder="Tuliskan keperluanmu"></textarea>

            <input type="file" id="fileDokumen" name="dokumen_file" class="ketr"
                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
        </div>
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
        const radios = document.getElementsByName("keterangan");
        const detailTextarea = document.getElementById("keterangan_detail");

        radios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'keperluan') {
                detailTextarea.style.display = 'block';
                fileDokumen.style.display = 'none';

                video.style.display = 'block';
                btnCapture.style.display = 'inline-block';

            } else if (radio.value === 'dokumen') {
                detailTextarea.style.display = 'block';
                fileDokumen.style.display = 'block';

                // Matikan kamera
                if (video.srcObject) {
                    let tracks = video.srcObject.getTracks();
                    tracks.forEach(track => track.stop());
                }
                video.style.display = 'none';
                canvas.style.display = 'none';
                previewInfo.innerHTML = "";

                btnCapture.style.display = 'none';
                btnRetake.style.display = 'none';
                btnUpload.style.display = 'inline-block';

            } else {
                // Sakit
                detailTextarea.style.display = 'none';
                detailTextarea.value = '';
                fileDokumen.style.display = 'none';

                video.style.display = 'block';
                btnCapture.style.display = 'inline-block';
            }
        });
    });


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
                previewInfo.innerHTML = `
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
