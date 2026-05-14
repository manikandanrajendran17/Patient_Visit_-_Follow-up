<?php

include "../config/db.php";

$id = base64_decode($_GET['id']);

$summary_sql = "

SELECT

    p.name,

    COUNT(v.visit_id) AS total_visits,

    MIN(v.visit_date) AS first_visit,

    MAX(v.visit_date) AS last_visit,

    DATEDIFF(

        MAX(v.visit_date),

        MIN(v.visit_date)

    ) AS total_days

FROM patients p

LEFT JOIN visits v
ON p.patient_id = v.patient_id

WHERE p.patient_id = '$id'

GROUP BY p.patient_id

";

$summary_result = mysqli_query($conn, $summary_sql);

$summary = mysqli_fetch_assoc($summary_result);

$visits_sql = "

SELECT *

FROM visits

WHERE patient_id = '$id'

ORDER BY visit_date DESC

";

$visits_result = mysqli_query($conn, $visits_sql);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <h3>
        <?php echo $summary['name']; ?>
        - Visit History
    </h3>

    <div class="row mt-4">

        <div class="col-md-3">

            <div class="card p-3 bg-light">

                <h5>Total Visits</h5>

                <h3>
                    <?php echo $summary['total_visits']; ?>
                </h3>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-3 bg-light">

                <h5>First Visit</h5>

                <h6>
                    <?php echo $summary['first_visit']; ?>
                </h6>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-3 bg-light">

                <h5>Last Visit</h5>

                <h6>
                    <?php echo $summary['last_visit']; ?>
                </h6>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-3 bg-light">

                <h5>Total Days</h5>

                <h3>
                    <?php echo $summary['total_days']; ?>
                </h3>

            </div>

        </div>

    </div>

    <table class="table table-bordered mt-4">

        <tr>

            <th>ID</th>
            <th>Visit Date</th>
            <th>Consultation Fee</th>
            <th>Lab Fee</th>
            <th>Follow-Up Due</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($visits_result)) { ?>

        <tr>

            <td>
                <?php echo $row['visit_id']; ?>
            </td>

            <td>
                <?php echo $row['visit_date']; ?>
            </td>

            <td>
                <?php echo $row['consultation_fee']; ?>
            </td>

            <td>
                <?php echo $row['lab_fee']; ?>
            </td>

            <td>
                <?php echo $row['follow_up_due']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>