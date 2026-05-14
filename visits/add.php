<?php

include "../config/db.php";

$patients = mysqli_query(
    $conn,
    "SELECT * FROM patients"
);

if(isset($_POST['submit'])){

    $patient_id = $_POST['patient_id'];

    $visit_date = $_POST['visit_date'];

    $consultation_fee = $_POST['consultation_fee'];

    $lab_fee = $_POST['lab_fee'];

    $sql = "

    INSERT INTO visits
    (

        patient_id,

        visit_date,

        consultation_fee,

        lab_fee,

        follow_up_due

    )

    VALUES
    (

        '$patient_id',

        '$visit_date',

        '$consultation_fee',

        '$lab_fee',

        DATE_ADD(
            '$visit_date',
            INTERVAL 7 DAY
        )

    )

    ";

    if(mysqli_query($conn, $sql)){

        echo "

        <div class='alert alert-success'>

            Visit Added Successfully

        </div>

        ";

    }else{

        echo mysqli_error($conn);

    }

}

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <h3>Add Visit</h3>

    <form method="POST">

        <div class="mb-3">

            <label>Patient</label>

            <select
                name="patient_id"
                class="form-control"
                required>

                <option value="">
                    Select Patient
                </option>

                <?php
                while($p = mysqli_fetch_assoc($patients)){
                ?>

                <option
                    value="<?php echo $p['patient_id']; ?>">

                    <?php echo $p['name']; ?>

                </option>

                <?php } ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Visit Date</label>

            <input
                type="date"
                name="visit_date"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Consultation Fee</label>

            <input
                type="number"
                name="consultation_fee"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Lab Fee</label>

            <input
                type="number"
                name="lab_fee"
                class="form-control"
                required>

        </div>

        <button
            type="submit"
            name="submit"
            class="btn btn-success">

            Add Visit

        </button>

    </form>

</div>

<?php include "../includes/footer.php"; ?>