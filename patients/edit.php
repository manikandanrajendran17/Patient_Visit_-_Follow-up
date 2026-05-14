<?php

include "../config/db.php";

$id = base64_decode($_GET['id']);

$select = mysqli_query(
$conn,
"SELECT * FROM patients
WHERE patient_id = '$id'"
);

$row = mysqli_fetch_assoc($select);

if(isset($_POST['update'])){

$name = $_POST['name'];

$dob = $_POST['dob'];

$join_date = $_POST['join_date'];

$phone = $_POST['phone'];

$address = $_POST['address'];

$sql = "

UPDATE patients

SET

name = '$name',

dob = '$dob',

join_date = '$join_date',

phone = '$phone',

address = '$address'

WHERE patient_id = '$id'

";

if(mysqli_query($conn, $sql)){

echo "

<div class='alert alert-success'>

Patient Updated Successfully

</div>

";

}

}

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

<h3>Edit Patient</h3>

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control"
value="<?php echo $row['name']; ?>">

</div>

<div class="mb-3">

<label>DOB</label>

<input type="date"
name="dob"
class="form-control"
value="<?php echo $row['dob']; ?>">

</div>

<div class="mb-3">

<label>Join Date</label>

<input type="date"
name="join_date"
class="form-control"
value="<?php echo $row['join_date']; ?>">

</div>

<div class="mb-3">

<label>Phone</label>

<input type="text"
name="phone"
class="form-control"
value="<?php echo $row['phone']; ?>">

</div>

<div class="mb-3">

<label>Address</label>

<textarea name="address"
class="form-control"><?php echo $row['address']; ?></textarea>

</div>

<button type="submit"
name="update"
class="btn btn-primary">

Update Patient

</button>

</form>

</div>

<?php include "../includes/footer.php"; ?>