var video = null;
var currentStream = null;
var currentFacingMode = "environment";

function initCamera() {

    video = document.getElementById("video-webcam");

    if (!video) {
        console.error("Video element tidak ditemukan");
        return;
    }

    startCamera();
}

async function startCamera() {

    try {

        video = document.getElementById("video-webcam");

        if (!video) {
            console.log("Video element tidak ditemukan");
            return;
        }

        // STOP kamera lama (WAJIB)
        if (currentStream) {

            currentStream.getTracks().forEach(function(track) {
                track.stop();
            });

            currentStream = null;

        }

        const stream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: {
                    ideal: currentFacingMode
                }
            },
            audio: false
        });

        currentStream = stream;

        video.srcObject = stream;

        await video.play();

    } catch (err) {

        console.error(err);

        alert(
            err.name + "\n" +
            err.message
        );

    }

}

window.addEventListener("beforeunload", function () {

    if (currentStream) {

        currentStream.getTracks().forEach(function(track) {
            track.stop();
        });

    }

});

function switchCamera() {

    if (currentFacingMode === "environment") {
        currentFacingMode = "user";
    } else {
        currentFacingMode = "environment";
    }

    startCamera();
}

function takeSnapshot() {

    var canvas = document.createElement("canvas");
    var context = canvas.getContext("2d");

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    context.drawImage(video, 0, 0);

    var dataURL = canvas.toDataURL("image/png");

    localStorage.setItem("image", dataURL);

    window.location.href = "/preview";
}

window.addEventListener("DOMContentLoaded", initCamera);