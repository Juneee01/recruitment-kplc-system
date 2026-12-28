<!DOCTYPE html>
<html>
<head>
    <title>Apply for Job</title>
</head>
<body>
    <h2>Job Application Form</h2>
    <form action="backend/apply.php" method="POST" enctype="multipart/form-data">
        <!-- Hidden field for job ID -->
        <input type="hidden" name="job_id" value="123">

        <!-- CV Upload -->
        <label for="cv">Upload CV:</label>
        <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" required>
        <br><br>

        <!-- Submit button -->
        <button type="submit">Apply</button>
    </form>
</body>
</html>
