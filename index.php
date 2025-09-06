 <?php
 $insert = false;
if(isset($_POST['name'])){
    $server= "127.0.0.1:3307";
    $username = "root";
    $password = "";
    //$database = "panchdata";

    $con = mysqli_connect($server, $username, $password);

    if(!$con){
        die("connection to this database failed due to".mysqli_connect_error());
    }
    // echo "Success connecting to the db";


    $name = $_POST['name'];
    $aadhar = $_POST['aadhar'];
    $service = $_POST['service'];
    $village = $_POST['village'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];


    $sql = "INSERT INTO `panchdata`.`wards` (`full_name`, `Aadhar_no`, `service`, `village`, `full_address`, `mobile`, `dt`) VALUES ('$name', '$aadhar', '$service', '$village', '$address', '$phone', current_timestamp());";
    //echo $sql;


    if($con->query($sql) == true){
        //echo "Successfully inserted";
        $insert = true;
    }
    else{
        echo "error: $sql <br> $con->error";
    }

    $con->close();
    
    }
  ?> 



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Gram Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Sriracha&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="background" src="panchayat_bg.jpg" alt="Panchayat">
    <div class="head">
        <h2>Panchayat Digital Seva Kendra</h2>
        <p>Bringing Panchayat Services Closer to You</p>

        <?php
          if($insert == true){
            echo "<p style='color:green;'>Thanks for submitting the form. You will soon be called for data verification.</p>";
          }
        ?>

    </div>

    <div class="container">
    <h2 style="font-size:35px; font-weight: 900;">Citizen Service Request Form</h2>
    <form action="index.php" method="POST">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="aadhaar">Aadhaar Number</label>
      <input type="text" id="aadhaar" name="aadhar" maxlength="12" required>

      <label for="service">Service Type</label>
      <select id="service" name="service" required>
        <option value="">-- Select a Service --</option>
        <option value="birth">Birth Certificate</option>
        <option value="death">Death Certificate</option>
        <option value="ration">Ration Card</option>
        <option value="complaint">Complaint/Grievance</option>
        <option value="other">Other</option>
      </select>

      <label for="village">Village/Area</label>
      <input type="text" id="village" name="village" required>

      <label for="address">Full Address</label>
      <textarea id="address" name="address" rows="3" required></textarea>

      <label for="phone">Mobile Number</label>
      <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required>

      <button type="submit">Submit Request</button>
    </form>
  </div>

</body>
</html>

