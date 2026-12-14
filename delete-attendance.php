
<?php
include('../conn/conn.php');

if (isset($_GET['attendance'])) {

    $attendance = (int) $_GET['attendance'];

    try {

        $query = "DELETE FROM tbl_attendance
                  WHERE tbl_attendance_id = :attendance";

        $stmt = $conn->prepare($query);

        $stmt->bindParam(
            ':attendance',
            $attendance,
            PDO::PARAM_INT
        );

        $query_execute = $stmt->execute();

        if ($query_execute) {

            echo "
                <script>
                    alert('Attendance deleted successfully!');
                    window.location.href = '../index.php';
                </script>
            ";

        } else {

            echo "
                <script>
                    alert('Failed to delete attendance!');
                    window.location.href = '../index.php';
                </script>
            ";

        }

    } catch (PDOException $e) {

        echo "Error: " . $e->getMessage();

    }

} else {

    header("Location: ../index.php");
    exit();

}
?>
