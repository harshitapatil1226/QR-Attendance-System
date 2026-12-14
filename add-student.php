
<?php
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        isset($_POST['student_name']) &&
        isset($_POST['course_section']) &&
        isset($_POST['generated_code'])
    ) {

        $studentName = trim($_POST['student_name']);
        $studentCourse = trim($_POST['course_section']);
        $generatedCode = trim($_POST['generated_code']);

        try {

            $stmt = $conn->prepare("
                INSERT INTO tbl_student
                (student_name, course_section, generated_code)
                VALUES
                (:student_name, :course_section, :generated_code)
            ");

            $stmt->bindParam(
                ":student_name",
                $studentName,
                PDO::PARAM_STR
            );

            $stmt->bindParam(
                ":course_section",
                $studentCourse,
                PDO::PARAM_STR
            );

            $stmt->bindParam(
                ":generated_code",
                $generatedCode,
                PDO::PARAM_STR
            );

            $stmt->execute();

            header("Location: ../masterlist.php");
            exit();

        } catch (PDOException $e) {

            echo "Student could not be added. Please try again.";

        }

    } else {

        echo "<script>
            alert('Please fill in all fields!');
            window.location.href = '../masterlist.php';
        </script>";

        exit();
    }

} else {

    header("Location: ../masterlist.php");
    exit();

}
?>
