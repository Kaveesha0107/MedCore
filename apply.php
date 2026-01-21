<?php 
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Fetching data
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $job = $_POST['type'];
    $spec = $_POST['Specialization'];
    $exp = $_POST['experience'];

    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == UPLOAD_ERR_OK) {
        // Define the target directory for uploads
        $targetDir = "uploads/"; // Make sure this directory exists and is writable
        $cvName = basename($_FILES['cv']['name']);
        $targetFilePath = $targetDir . $cvName;

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFilePath)) {
            // Prepare the SQL query to insert data into the database
            $sqlupload = "INSERT INTO staffrequest (name, phone, email, jobrole, specialization, yearsofexp, cv, cv_name) VALUES ('$name', '$phone', '$email', '$job', '$spec', '$exp', '$targetFilePath', '$cvName')";
            
            // Execute the query
            if ($con->query($sqlupload)) {
                echo "<script>alert('Application submitted successfully!'); window.location.href='home.php';</script>";
            } else {
                echo "Error: " . $con->error;
            }
        } else {
            echo "File upload error!";
        }
    } else {
        echo "File upload error!";
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MedCore Careers</title>
    <link rel="stylesheet" href="./Styles/cvform.css" />
  </head>
  <body>
    <div class="container">
      <div class="header">
        <a href="#"><img src="./Photos/logo.png" width="80px" /></a>
        <h1>Join MedCore!</h1>
        <p>
          We're always looking for talented doctors and dietitians. Apply now!
        </p>
      </div>
      <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="full-name">Full Name:</label>
          <input
            type="text"
            id="full-name"
            name="full_name"
            placeholder="Your Full Name"
            required
          />
        </div>

        <div class="form-group">
          <label for="email">Email Address:</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="you@example.com"
            required
          />
        </div>

        <div class="form-group">
          <label for="phone">Phone Number:</label>
          <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="011-456-7890"
            required
          />
        </div>

        <div class="input-group">
          <label for="type">Job Role</label>
          <select id="type" name="type" required>
            <option value="">Select Job Role</option>
            <option value="Doctor">Doctor</option>
            <option value="Dietitian">Dietitian</option>
          </select>
        </div>
        <br />
        <div class="form-group">
          <label for="Specialization">Specialization:</label>
          <input
            type="text"
            id="Specialization"
            name="Specialization"
            placeholder="e.g., Cardiologist"
          />
        </div>

        <div class="form-group">
          <label for="experience">Years of Experience:</label>
          <input
            type="number"
            id="experience"
            name="experience"
            min="0"
            max="50"
            placeholder="0"
            required
          />
        </div>

        <div class="form-group">
          <label for="cv">Upload CV (PDF/DOC):</label>
          <input
            type="file"
            id="cv"
            name="cv"
            accept=".pdf, .doc, .docx"
            required
          />
        </div>

        <button type="submit">Submit Application</button>
      </form>
    </div>
  </body>
</html>
