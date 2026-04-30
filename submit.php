<?php

$connection = mysqli_connect(
    "localhost",
    "root",
    "",
    "feedback_portal"
);

if (!$connection) {
    die("Connection Failed");
}

$student_name = $_POST['student_name'];
$enrollment = $_POST['enrollment'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$faculty_name = $_POST['faculty_name'];
$class_type = $_POST['class_type'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];

$sql = "INSERT INTO feedbacks
(
student_name,
enrollment,
email,
subject_name,
faculty_name,
class_type,
rating,
feedback
)

VALUES
(
'$student_name',
'$enrollment',
'$email',
'$subject',
'$faculty_name',
'$class_type',
'$rating',
'$feedback'
)";

$result = mysqli_query($connection, $sql);

if($result)
{
    echo "
    <h2>Feedback Submitted Successfully!</h2>
    ";
}
else
{
    echo "Error";
}

?>