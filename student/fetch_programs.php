<?php
require '../includes/db.php';

if(isset($_POST['university_id'])) {
    $id = intval($_POST['university_id']);
    $stmt = $conn->prepare("SELECT id, program_name FROM programs WHERE university_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $programs = [];
    while($row = $result->fetch_assoc()) {
        $programs[] = $row;
    }
    echo json_encode($programs);
}
?>
