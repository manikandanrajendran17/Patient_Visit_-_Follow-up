<?php

include "../config/db.php";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $join_date = $_POST['join_date'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // DOB validation
    if($dob > date("Y-m-d")){

        echo "<div class='alert alert-danger'>
                DOB cannot be future date
              </div>";

    }else{

        $sql = "INSERT INTO patients
                (name, dob, join_date, phone, address)

                VALUES

                ('$name', '$dob', '$join_date',
                 '$phone', '$address')";

        if(mysqli_query($conn, $sql)){

            echo "<div class='alert alert-success'>
                    Patient Added Successfully
                  </div>";

        }else{

            echo "Error : " . mysqli_error($conn);

        }

    }

}

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <h3>Add Patient</h3>

    <form method="POST">

        <div class="mb-3">

            <label>Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>DOB</label>

            <input type="date"
                   name="dob"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Join Date</label>

            <input type="date"
                   name="join_date"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Phone</label>

            <input type="text"
                   name="phone"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Address</label>

            <textarea name="address"
                      class="form-control"></textarea>

        </div>

        <button type="submit"
                name="submit"
                class="btn btn-primary">

            Add Patient

        </button>

    </form>

</div>

<?php include "../includes/footer.php"; ?>