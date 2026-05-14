<?php

include "../config/db.php";

$id = base64_decode($_GET['id']);

$sql = "

SELECT

    p.*,

    TIMESTAMPDIFF(
        YEAR,
        p.dob,
        CURDATE()
    ) AS age,

    MAX(v.visit_date) AS last_visit,

    DATEDIFF(
        CURDATE(),
        MAX(v.visit_date)
    ) AS days_since_last_visit,

    MAX(v.follow_up_due) AS next_followup,

    CASE

        WHEN MAX(v.follow_up_due) < CURDATE()
        THEN 'Overdue'

        ELSE 'Upcoming'

    END AS followup_status

FROM patients p

LEFT JOIN visits v
ON p.patient_id = v.patient_id

WHERE p.patient_id = '$id'

GROUP BY p.patient_id

";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <h3>Patient Details</h3>

    <table class="table table-bordered">

        <tr>
            <th>Name</th>
            <td><?php echo $row['name']; ?></td>
        </tr>

        <tr>
            <th>Age</th>
            <td><?php echo $row['age']; ?></td>
        </tr>

        <tr>
            <th>Phone</th>
            <td><?php echo $row['phone']; ?></td>
        </tr>

        <tr>
            <th>Address</th>
            <td><?php echo $row['address']; ?></td>
        </tr>

        <tr>
            <th>Last Visit</th>
            <td><?php echo $row['last_visit']; ?></td>
        </tr>

        <tr>
            <th>Days Since Last Visit</th>
            <td>
                <?php echo $row['days_since_last_visit']; ?>
            </td>
        </tr>

        <tr>
            <th>Next Follow-Up</th>
            <td>
                <?php echo $row['next_followup']; ?>
            </td>
        </tr>

        <tr>
            <th>Follow-Up Status</th>
            <td>
                <?php echo $row['followup_status']; ?>
            </td>
        </tr>

    </table>

     <a href="../visits/patient_visits.php?id=<?php echo base64_encode($row['patient_id']); ?>"

      class="btn btn-primary mt-3">

       View Visit History

         </a>


</div>

<?php include "../includes/footer.php"; ?>