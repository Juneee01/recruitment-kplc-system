<?php
include 'db_connect.php';
include 'mailer_config.php';

$application_id = $_POST['application_id'];
$new_status = $_POST['status'];

// Update status in database
$sql = "UPDATE applications SET status='$new_status' WHERE application_id='$application_id'";

if ($conn->query($sql) === TRUE) {
    // Get applicant email + job title
    $sql_info = "SELECT users.email, jobs.title 
                 FROM applications
                 JOIN users ON applications.applicant_id = users.user_id
                 JOIN jobs ON applications.job_id = jobs.job_id
                 WHERE applications.application_id='$application_id'";
    $result_info = $conn->query($sql_info);

    if ($result_info->num_rows > 0) {
        $info = $result_info->fetch_assoc();
        $applicant_email = $info['email'];
        $job_title = $info['title'];

        // Send email to applicant
        $subject = "Application Status Updated";
        $message = "Your application for the job '".$job_title."' has been updated to: ".$new_status.".";
        sendMail($applicant_email, $subject, $message);
    }

    echo "Application status updated and applicant notified!";
} else {
    echo "Error updating status.";
}

$conn->close();
?>
