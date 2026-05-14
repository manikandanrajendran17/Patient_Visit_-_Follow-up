<?php

include "../config/db.php";

$birthdays_sql = "

SELECT

    *,

    TIMESTAMPDIFF(
        YEAR,
        dob,
        CURDATE()
    ) AS current_age

FROM patients

WHERE DATE_FORMAT(dob, '%m-%d')

BETWEEN

DATE_FORMAT(CURDATE(), '%m-%d')

AND

DATE_FORMAT(
    DATE_ADD(CURDATE(), INTERVAL 30 DAY),
    '%m-%d'
)

";

$birthdays_result = mysqli_query(
    $conn,
    $birthdays_sql
);

$special_age_sql = "

SELECT

    *,

    TIMESTAMPDIFF(
        YEAR,
        dob,
        CURDATE()
    ) AS age

FROM patients

WHERE

TIMESTAMPDIFF(
    YEAR,
    dob,
    CURDATE()
)

IN (40, 50, 60)

";

$special_age_result = mysqli_query(
    $conn,
    $special_age_sql
);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4 mb-4">

    <h3>Birthdays In Next 30 Days</h3>

    <table class="table table-bordered mt-3">

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Current Age</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($birthdays_result)) { ?>

        <tr>

            <td>
                <?php echo $row['patient_id']; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>
                <?php echo $row['dob']; ?>
            </td>

            <td>
                <?php echo $row['current_age']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<div class="card p-4">

    <h3>Patients Turning 40 / 50 / 60</h3>

    <table class="table table-bordered mt-3">

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Age</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($special_age_result)) { ?>

        <tr>

            <td>
                <?php echo $row['patient_id']; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>
                <?php echo $row['dob']; ?>
            </td>

            <td>
                <?php echo $row['age']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>