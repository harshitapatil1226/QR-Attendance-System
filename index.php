
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QR Code Attendance System</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');

        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to bottom,
                rgba(255,255,255,0.15),
                rgba(0,0,0,0.15)),
                radial-gradient(at top center,
                rgba(255,255,255,0.40),
                rgba(0,0,0,0.40) 120%) #989898;

            background-blend-mode: multiply, multiply;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 91.5vh;
            padding: 20px;
        }

        .attendance-container {
            width: 100%;
            max-width: 1400px;
            border-radius: 20px;
            padding: 30px;
            background-color: rgba(255,255,255,0.9);
        }

        .attendance-container > div {
            box-shadow: rgba(0,0,0,0.24) 0px 3px 8px;
            border-radius: 10px;
            padding: 25px;
            background: white;
            margin-bottom: 15px;
        }

        .attendance-list {
            flex: 1;
            min-width: 0;
        }

        .qr-container {
            min-width: 280px;
        }

        #qr-reader {
            width: 100%;
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
        }

        #qr-reader video {
            width: 100% !important;
            object-fit: cover;
        }

        #scanner-status {
            font-size: 13px;
            text-align: center;
            margin-top: 12px;
            color: #333;
        }

        .qr-detected-container {
            margin-top: 15px;
        }

        @media(max-width: 768px) {
            .attendance-container {
                padding: 15px;
            }

            .qr-container,
            .attendance-list {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <a class="navbar-brand ml-3" href="./index.php">
            QR Code Attendance System
        </a>

        <button class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navbarSupportedContent">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav mr-auto">

                <li class="nav-item active">
                    <a class="nav-link" href="./index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="./masterlist.php">
                        List of Students
                    </a>
                </li>

            </ul>

        </div>

    </nav>


    <!-- Main Section -->
    <div class="main">

        <div class="attendance-container row">

            <!-- QR Scanner -->
            <div class="qr-container col-lg-4 col-md-12">

                <div class="scanner-con">

                    <h5 class="text-center">
                        Scan your QR Code here for attendance
                    </h5>

                    <div id="qr-reader"></div>

                    <p id="scanner-status">
                        Initializing camera...
                    </p>

                    <button type="button"
                        class="btn btn-secondary btn-sm btn-block"
                        id="restart-button"
                        onclick="restartScanner()"
                        style="display:none;">

                        Restart Scanner

                    </button>

                </div>


                <!-- QR Detected -->
                <div class="qr-detected-container"
                    style="display:none;">

                    <form action="./endpoint/add-attendance.php"
                        method="POST">

                        <h4 class="text-center">
                            Student QR Detected!
                        </h4>

                        <p class="text-center">
                            QR Code successfully scanned.
                        </p>

                        <input type="hidden"
                            id="detected-qr-code"
                            name="qr_code">

                        <button type="submit"
                            class="btn btn-dark form-control">

                            Submit Attendance

                        </button>

                        <button type="button"
                            class="btn btn-secondary form-control mt-2"
                            onclick="restartScanner()">

                            Scan Again

                        </button>

                    </form>

                </div>

            </div>


            <!-- Attendance List -->
            <div class="attendance-list col-lg-8 col-md-12">

                <h4>List of Present Students</h4>

                <div class="table-container table-responsive">

                    <table class="table text-center table-sm"
                        id="attendanceTable">

                        <thead class="thead-dark">

                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Course & Section</th>
                                <th>Time In</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        include('./conn/conn.php');

                        $stmt = $conn->prepare("
                            SELECT *
                            FROM tbl_attendance
                            LEFT JOIN tbl_student
                            ON tbl_student.tbl_student_id =
                            tbl_attendance.tbl_student_id
                            ORDER BY tbl_attendance.tbl_attendance_id DESC
                        ");

                        $stmt->execute();

                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($result as $row) {

                            $attendanceID = (int)$row["tbl_attendance_id"];

                            $studentName = htmlspecialchars(
                                $row["student_name"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                            $studentCourse = htmlspecialchars(
                                $row["course_section"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                            $timeIn = htmlspecialchars(
                                $row["time_in"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            );

                        ?>

                            <tr>

                                <th>
                                    <?php echo $attendanceID; ?>
                                </th>

                                <td>
                                    <?php echo $studentName; ?>
                                </td>

                                <td>
                                    <?php echo $studentCourse; ?>
                                </td>

                                <td>
                                    <?php echo $timeIn; ?>
                                </td>

                                <td>

                                    <button
                                        class="btn btn-danger"
                                        onclick="deleteAttendance(<?php echo $attendanceID; ?>)">

                                        X

                                    </button>

                                </td>

                            </tr>

                        <?php
                        }
                        ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <!-- JavaScript Libraries -->

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>


    <!-- HTML5 QR Code Library -->

    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>


    <script>

        let html5QrCode = null;
        let scannerRunning = false;
        let scanLocked = false;


        // Start QR Scanner
        async function startScanner() {

            const status = document.getElementById("scanner-status");

            status.innerText = "Checking camera...";

            if (typeof Html5Qrcode === "undefined") {

                status.innerText =
                    "QR Scanner library failed to load. Check internet and refresh.";

                return;

            }

            try {

                html5QrCode = new Html5Qrcode(
                    "qr-reader",
                    {
                        formatsToSupport: [
                            Html5QrcodeSupportedFormats.QR_CODE
                        ],
                        verbose: false
                    }
                );


                // Camera settings
                const config = {

                    fps: 20,

                    qrbox: function(viewfinderWidth, viewfinderHeight) {

                        const size = Math.floor(
                            Math.min(viewfinderWidth, viewfinderHeight) * 0.85
                        );

                        return {
                            width: size,
                            height: size
                        };

                    },

                    aspectRatio: 1.0,

                    disableFlip: false

                };


                // Find available cameras
                const cameras = await Html5Qrcode.getCameras();

                if (!cameras || cameras.length === 0) {

                    status.innerText = "No camera found on this device.";

                    return;

                }


                // Select camera
                let selectedCamera = cameras[0];

                const backCamera = cameras.find(camera =>
                    /back|rear|environment/i.test(camera.label)
                );

                if (backCamera) {

                    selectedCamera = backCamera;

                }


                status.innerText = "Starting camera...";


                // Start camera
                await html5QrCode.start(

                    selectedCamera.id,

                    config,

                    async function(decodedText) {

                        if (scanLocked) {
                            return;
                        }

                        scanLocked = true;

                        document.getElementById("detected-qr-code").value =
                            decodedText;

                        status.innerText = "QR Code detected!";

                        try {

                            await html5QrCode.stop();

                            scannerRunning = false;

                        } catch(error) {

                            console.error("Stop error:", error);

                        }

                        document.querySelector(
                            ".scanner-con"
                        ).style.display = "none";

                        document.querySelector(
                            ".qr-detected-container"
                        ).style.display = "block";

                    },

                    function(errorMessage) {

                        // Normal scanning errors are ignored.

                    }

                );


                scannerRunning = true;

                status.innerText =
                    "Camera started. Hold QR Code clearly in front of camera.";


            } catch(error) {

                console.error("Scanner Error:", error);

                status.innerText =
                    "Camera error: " + error;

            }

        }


        // Restart Scanner
        async function restartScanner() {

            document.querySelector(
                ".qr-detected-container"
            ).style.display = "none";

            document.querySelector(
                ".scanner-con"
            ).style.display = "block";

            document.getElementById(
                "detected-qr-code"
            ).value = "";

            scanLocked = false;

            document.getElementById("scanner-status").innerText =
                "Restarting camera...";

            if (html5QrCode && scannerRunning) {

                try {

                    await html5QrCode.stop();

                    scannerRunning = false;

                } catch(error) {

                    console.error(error);

                }

            }

            if (html5QrCode) {

                try {

                    await html5QrCode.clear();

                } catch(error) {

                    console.error(error);

                }

            }

            document.getElementById("qr-reader").innerHTML = "";

            startScanner();

        }


        // Delete Attendance
        function deleteAttendance(id) {

            if (confirm("Do you want to remove this attendance?")) {

                window.location.href =
                    "./endpoint/delete-attendance.php?attendance=" +
                    encodeURIComponent(id);

            }

        }


        // Load Scanner
        document.addEventListener("DOMContentLoaded", function() {

            startScanner();

        });

    </script>

</body>
</html>
