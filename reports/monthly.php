<?php

include "../config/db.php";

$visits_sql = "

SELECT

    DATE_FORMAT(
        visit_date,
        '%Y-%m'
    ) AS month,

    COUNT(*) AS total_visits

FROM visits

GROUP BY month

ORDER BY month DESC

";

$visits_result = mysqli_query(
    $conn,
    $visits_sql
);

$patients_sql = "

SELECT

    DATE_FORMAT(
        join_date,
        '%Y-%m'
    ) AS join_month,

    COUNT(*) AS total_patients

FROM patients

GROUP BY join_month

ORDER BY join_month DESC

";

$patients_result = mysqli_query(
    $conn,
    $patients_sql
);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4 mb-4">

    <h3>Monthly Visits Report</h3>

    <table class="table table-bordered mt-3">

        <tr>

            <th>Month</th>
            <th>Total Visits</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($visits_result)) { ?>

        <tr>

            <td>
                <?php echo $row['month']; ?>
            </td>

            <td>
                <?php echo $row['total_visits']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<div class="card p-4">

    <h3>Patients Joined Per Month</h3>

    <table class="table table-bordered mt-3">

        <tr>

            <th>Join Month</th>
            <th>Total Patients</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($patients_result)) { ?>

        <tr>

            <td>
                <?php echo $row['join_month']; ?>
            </td>

            <td>
                <?php echo $row['total_patients']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>