<?php

// get admission_class field from form
$admission_class =$_POST["admission_class"];
// get current year
$year = date("Y");



// Database connection
$conn = new mysqli("localhost", "root", "", "aict_project");

$admission_no = "";
$last_id = 0;

// Query to get last student_id
$sql = "SELECT student_id FROM Students ORDER BY student_id DESC LIMIT 1";

$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $last_id = $row['student_id'];
    $admission_no= $year.'-'.$admission_class.'-'.($last_id+1);
} else {
    $admission_no = $year.'-'.$admission_class.'-'.($last_id+1);
}


    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $religion = $_POST['religion'];
    $email = $_POST['email'];
    $cnic = $_POST['cnic'];
    $dob = $_POST['dob'];
    $blood_group = $_POST['blood-group'];
    $category = $_POST['category'];
    $phone_no = $_POST['phone_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $adress = $_POST['Adress'];
 

    $father_name = $_POST['father_name'];
    $father_occupation = $_POST['father_occupation'];
    $father_phone  = $_POST['father_phone'];
    $mother_name   = $_POST['mother_name'];
    $mother_occupation  = $_POST['mother_occupation'];
    $mother_phone  = $_POST['mother_phone'];
    $guardian_name  = $_POST['guardian_name'];
    $guardian_relation  = $_POST['guardian_relation'];

    $previous_school    = $_POST['previous_school'];
    $previous_class     = $_POST['previous_class'];
    $transfer_certificate_no = $_POST['transfer_certificate_no'];
    $admission_class = $_POST['admission_class'];
    $section  = $_POST['section'];
    $admission_date  = $_POST['admission_date'];
    $admission_type  = $_POST['admission_type'];
    $fees_category = $_POST['fees_category'];
    $photo = $_POST['photo_path'];
    $signature = $_POST['signature_path'];


$sql = "INSERT INTO `Students` (
    `admision_no`, `full_name`, `date_of_birth`, `gender`, `blood_group`, `religion`, `category`,
    `cnic_no`, `email`, `phone_no`, `whatsapp_no`, `state`, `city`, `adress`,
    `father_name`, `father_occupation`, `father_phone`,
    `mother_name`, `mother_occupation`, `mother_phone`,
    `guardian_name`, `guardian_relation`,
    `previous_school`, `previous_class`, `tc_no`,
    `admission_class`, `section`, `admission_date`, `admission_type`, `fees_category`, `photo_path`, `signature_path`
) VALUES (
    '$admission_no', '$name', '$dob', '$gender', '$blood_group', '$religion', '$category',
    '$cnic', '$email', '$phone_no', '$whatsapp_no', '$state', '$city', '$adress',
    '$father_name', '$father_occupation', '$father_phone',
    '$mother_name', '$mother_occupation', '$mother_phone',
    '$guardian_name', '$guardian_relation',
    '$previous_school', '$previous_class', '$transfer_certificate_no',
    '$admission_class', '$section', '$admission_date', '$admission_type', '$fees_category', '$photo', '$signature'
)";






if(mysqli_query($conn, $sql)) {
    echo "<h1 style='color:red; text-align:center;'>Thanks for Registration </h1>";
}
else {
    echo "error";
}
?>

