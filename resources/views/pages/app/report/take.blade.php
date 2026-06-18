@extends('layouts.no-nav')

@section('title', 'Ambil Laporan')

@section('content')

<style>
.camera-container {
    position: relative;
    width: 100%;
    max-width: 480px;
    height: 75vh;
    margin: 0 auto;
    background: black;
    overflow: hidden;
    border-radius: 12px;
}

#video-webcam,
#photo-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.btn-switch {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(255,255,255,0.95);
    border: none;
    font-size: 22px;
    z-index: 9999;
}

.btn-capture {
    position: absolute;
    bottom: 18px;
    left: 50%;
    transform: translateX(-50%);
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #0d6efd;
    border: none;
    color: white;
    font-size: 26px;
}

.photo-actions {
    position: absolute;
    bottom: 18px;
    width: 100%;
    display: flex;
    justify-content: space-around;
}

.camera-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.camera-modal-box {
    background: white;
    padding: 24px;
    border-radius: 16px;
    max-width: 320px;
    width: 90%;
    text-align: center;
}
</style>

{{-- BUTTON BACK --}}
<div class="mb-2">
    <a href="{{ route('home') }}" class="btn btn-light btn-sm">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>
</div>

<!-- POPUP IZIN -->
<div id="cameraModal" class="camera-modal">

    <div class="camera-modal-box">

        <div style="font-size:40px;">📷</div>

        <h5>Izin Kamera</h5>

        <p style="font-size:14px;">
            Aplikasi membutuhkan akses kamera untuk mengambil foto laporan.
        </p>

        <button
            id="btnAllowCamera"
            class="btn btn-primary mt-2 w-100">

            Izinkan Kamera

        </button>

    </div>

</div>

<div class="camera-container">

    <video
        id="video-webcam"
        autoplay
        playsinline
        muted>
    </video>

    <img
        id="photo-preview"
        style="display:none;" />

    <!-- SWITCH -->
    <button
        type="button"
        onclick="switchCamera()"
        class="btn-switch">

        <i class="fas fa-rotate"></i>

    </button>

    <!-- CAPTURE -->
    <button
        id="captureBtn"
        type="button"
        onclick="takeSnapshot()"
        class="btn-capture">

        <i class="fas fa-camera"></i>

    </button>

    <!-- ACTIONS -->
    <div
        id="photoActions"
        class="photo-actions"
        style="display:none;">

        <button
            onclick="retakePhoto()"
            class="btn btn-secondary">

            Ulangi Foto

        </button>

        <button
            onclick="usePhoto()"
            class="btn btn-primary">

            Gunakan Foto

        </button>

    </div>

</div>

@endsection

@section('scripts')

<script>

let video = document.getElementById("video-webcam");
let preview = document.getElementById("photo-preview");
let captureBtn = document.getElementById("captureBtn");
let photoActions = document.getElementById("photoActions");

let currentStream = null;
let facingMode = "environment";

let capturedImage = null;

/* START CAMERA */

async function startCamera() {

    if (currentStream) {

        currentStream
            .getTracks()
            .forEach(track => track.stop());

    }

    const stream =
        await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: facingMode
            }
        });

    video.srcObject = stream;

    currentStream = stream;

}

/* SWITCH */

function switchCamera() {

    facingMode =
        facingMode === "environment"
            ? "user"
            : "environment";

    startCamera();

}

/* SNAPSHOT */

function takeSnapshot() {

    const canvas =
        document.createElement("canvas");

    canvas.width =
        video.videoWidth;

    canvas.height =
        video.videoHeight;

    const ctx =
        canvas.getContext("2d");

    ctx.drawImage(
        video,
        0,
        0
    );

    capturedImage =
        canvas.toDataURL("image/jpeg");

    preview.src =
        capturedImage;

    preview.style.display =
        "block";

    video.style.display =
        "none";

    captureBtn.style.display =
        "none";

    photoActions.style.display =
        "flex";

}

/* RETAKE */

function retakePhoto() {

    preview.style.display =
        "none";

    video.style.display =
        "block";

    captureBtn.style.display =
        "block";

    photoActions.style.display =
        "none";

}

/* USE PHOTO */

function usePhoto() {

    localStorage.setItem(
        "image",
        capturedImage
    );

    window.location.href =
        "{{ route('report.create') }}";

}

/* POPUP SEKALI SAJA */

document.addEventListener("DOMContentLoaded", () => {

    const modal =
        document.getElementById("cameraModal");

    const allowBtn =
        document.getElementById("btnAllowCamera");

    const firstTime =
        !localStorage.getItem(
            "camera_permission_shown"
        );

    if (firstTime) {

        modal.style.display =
            "flex";

    }
    else {

        startCamera();

    }

    allowBtn.addEventListener(
        "click",
        async () => {

            localStorage.setItem(
                "camera_permission_shown",
                "true"
            );

            modal.style.display =
                "none";

            await startCamera();

        }
    );

});

</script>

@endsection