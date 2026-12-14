
<?php
include('./conn/conn.php');

$stmt = $conn->prepare("SELECT * FROM tbl_student ORDER BY tbl_student_id DESC");
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QR Code Attendance System</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.css">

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

        .student-container {
            width: 95%;
            max-width: 1400px;
            border-radius: 20px;
            padding: 30px;
            background-color: rgba(255,255,255,0.9);
        }

        .student-container > div {
            box-shadow: rgba(0,0,0,0.24) 0px 3px 8px;
            border-radius: 10px;
            padding: 30px;
            background: white;
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .qr-image {
            max-width: 100%;
            height: auto;
        }

        @media(max-width: 600px) {
            .student-container {
                width: 100%;
                padding: 12px;
            }

            .student-container > div {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <a class="navbar-brand ml-4" href="./index.php">
            QR Code Attendance System
        </a>

        <button class="navbar-toggler" type="button"
            data-toggle="collapse"
            data-target="#navbarSupportedContent">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav mr-auto">

                <li class="nav-item">
                    <a class="nav-link" href="./index.php">Home</a>
                </li>

                <li class="nav-item active">
                    <a class="nav-link" href="./masterlist.php">
                        List of Students
                    </a>
                </li>

            </ul>

        </div>

    </nav>


    <!-- Main Section -->
    <div class="main">

        <div class="student-container">

            <div class="student-list">

                <div class="title">

                    <h4>List of Students</h4>

                    <button class="btn btn-dark"
                        data-toggle="modal"
                        data-target="#addStudentModal">

                        Add Student

                    </button>

                </div>

                <hr>

                <div class="table-container table-responsive">

                    <table class="table text-center table-sm"
                        id="studentTable">

                        <thead class="thead-dark">

                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Course & Section</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($result as $row):

                            $studentID = (int)$row['tbl_student_id'];

                            $studentName = htmlspecialchars(
                                $row['student_name'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );

                            $studentCourse = htmlspecialchars(
                                $row['course_section'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );

                            $qrCode = $row['generated_code'] ?? '';

                            $qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data="
                                . urlencode($qrCode);

                        ?>

                            <tr>

                                <th id="studentID-<?php echo $studentID; ?>">
                                    <?php echo $studentID; ?>
                                </th>

                                <td id="studentName-<?php echo $studentID; ?>">
                                    <?php echo $studentName; ?>
                                </td>

                                <td id="studentCourse-<?php echo $studentID; ?>">
                                    <?php echo $studentCourse; ?>
                                </td>

                                <td>

                                    <!-- QR Button -->
                                    <button class="btn btn-success btn-sm"
                                        data-toggle="modal"
                                        data-target="#qrCodeModal<?php echo $studentID; ?>">

                                        <img
                                            src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png"
                                            width="16"
                                            alt="QR">

                                    </button>


                                    <!-- QR Modal -->
                                    <div class="modal fade"
                                        id="qrCodeModal<?php echo $studentID; ?>"
                                        tabindex="-1">

                                        <div class="modal-dialog">

                                            <div class="modal-content">

                                                <div class="modal-header">

                                                    <h5 class="modal-title">
                                                        <?php echo $studentName; ?>'s QR Code
                                                    </h5>

                                                    <button type="button"
                                                        class="close"
                                                        data-dismiss="modal">

                                                        <span>&times;</span>

                                                    </button>

                                                </div>

                                                <div class="modal-body text-center">

                                                    <img
                                                        src="<?php echo htmlspecialchars($qrImage, ENT_QUOTES, 'UTF-8'); ?>"
                                                        class="qr-image"
                                                        alt="Student QR Code">

                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button"
                                                        class="btn btn-secondary"
                                                        data-dismiss="modal">

                                                        Close

                                                    </button>

                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                    <!-- Update Button -->
                                    <button class="btn btn-secondary btn-sm"
                                        onclick="updateStudent(<?php echo $studentID; ?>)">

                                        &#128393;

                                    </button>


                                    <!-- Delete Button -->
                                    <button class="btn btn-danger btn-sm"
                                        onclick="deleteStudent(<?php echo $studentID; ?>)">

                                        &#10006;

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <!-- Add Student Modal -->
    <div class="modal fade"
        id="addStudentModal"
        data-backdrop="static"
        data-keyboard="false"
        tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">Add Student</h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <form action="./endpoint/add-student.php" method="POST">

                        <div class="form-group">

                            <label>Full Name:</label>

                            <input type="text"
                                class="form-control"
                                id="studentName"
                                name="student_name"
                                required>

                        </div>

                        <div class="form-group">

                            <label>Course and Section:</label>

                            <input type="text"
                                class="form-control"
                                id="studentCourse"
                                name="course_section"
                                required>

                        </div>

                        <button type="button"
                            class="btn btn-secondary form-control qr-generator"
                            onclick="generateQrCode()">

                            Generate QR Code

                        </button>


                        <div class="qr-con text-center mt-3"
                            style="display:none;">

                            <input type="hidden"
                                id="generatedCode"
                                name="generated_code">

                            <p>Take a picture of your QR Code.</p>

                            <img
                                src=""
                                id="qrImg"
                                class="qr-image mb-3"
                                alt="Generated QR Code">

                        </div>


                        <div class="modal-footer modal-close"
                            style="display:none;">

                            <button type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">

                                Close

                            </button>

                            <button type="submit"
                                class="btn btn-dark">

                                Add Student

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Update Student Modal -->
    <div class="modal fade"
        id="updateStudentModal"
        data-backdrop="static"
        data-keyboard="false"
        tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">Update Student</h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <form action="./endpoint/update-student.php"
                        method="POST">

                        <input type="hidden"
                            id="updateStudentId"
                            name="tbl_student_id">

                        <div class="form-group">

                            <label>Full Name:</label>

                            <input type="text"
                                class="form-control"
                                id="updateStudentName"
                                name="student_name"
                                required>

                        </div>

                        <div class="form-group">

                            <label>Course and Section:</label>

                            <input type="text"
                                class="form-control"
                                id="updateStudentCourse"
                                name="course_section"
                                required>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">

                                Close

                            </button>

                            <button type="submit"
                                class="btn btn-dark">

                                Update Student

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.js"></script>


    <script>

        // Initialize DataTable
        $(document).ready(function() {

            $('#studentTable').DataTable();

        });


        // Update Student
        function updateStudent(id) {

            let studentName = document.getElementById(
                "studentName-" + id
            ).innerText;

            let studentCourse = document.getElementById(
                "studentCourse-" + id
            ).innerText;

            $("#updateStudentId").val(id);

            $("#updateStudentName").val(studentName);

            $("#updateStudentCourse").val(studentCourse);

            $("#updateStudentModal").modal("show");

        }


        // Delete Student
        function deleteStudent(id) {

            if (confirm("Do you want to delete this student?")) {

                window.location.href =
                    "./endpoint/delete-student.php?student=" +
                    encodeURIComponent(id);

            }

        }


        // Generate Random QR Code
        function generateRandomCode(length) {

            const characters =
                '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

            let randomString = '';

            for (let i = 0; i < length; i++) {

                const randomIndex = Math.floor(
                    Math.random() * characters.length
                );

                randomString += characters.charAt(randomIndex);

            }

            return randomString;

        }


        // Generate QR Code
        function generateQrCode() {

            const studentName =
                document.getElementById('studentName').value.trim();

            const studentCourse =
                document.getElementById('studentCourse').value.trim();

            if (studentName === '' || studentCourse === '') {

                alert("Please enter student name and course first.");

                return;

            }

            const qrImg = document.getElementById('qrImg');

            const generatedCode = generateRandomCode(10);

            document.getElementById('generatedCode').value =
                generatedCode;

            const apiUrl =
                "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data="
                + encodeURIComponent(generatedCode);

            qrImg.src = apiUrl;

            document.querySelector('.qr-con').style.display = 'block';

            document.querySelector('.modal-close').style.display = 'flex';

            document.querySelector('.qr-generator').style.display = 'none';

        }

    </script>

</body>
</html>
