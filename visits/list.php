<?php

include "../config/db.php";

$sql = "

SELECT

    v.*,

    p.name,

    DATEDIFF(
        CURDATE(),
        v.visit_date
    ) AS days_since_visit,

    CASE

        WHEN v.follow_up_due < CURDATE()
        THEN 'Overdue'

        ELSE 'Upcoming'

    END AS followup_status

FROM visits v

LEFT JOIN patients p
ON v.patient_id = p.patient_id

ORDER BY v.visit_date DESC

";

$result = mysqli_query($conn, $sql);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">

        <h3>Visits List</h3>

        <a href="add.php"
           class="btn btn-success">

           Add Visit

        </a>

    </div>

    <table class="table table-bordered">

        <tr>

            <th>ID</th>
            <th>Patient</th>
            <th>Visit Date</th>
            <th>Consultation Fee</th>
            <th>Lab Fee</th>
            <th>Follow-Up Due</th>
            <th>Days Since Visit</th>
            <th>Status</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td>
                <?php echo $row['visit_id']; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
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

            <td>
                <?php echo $row['days_since_visit']; ?>
            </td>

            <td>

                <?php

                if($row['followup_status'] == 'Overdue'){

                    echo "<span class='badge bg-danger'>
                            Overdue
                          </span>";

                }else{

                    echo "<span class='badge bg-success'>
                            Upcoming
                          </span>";

                }

                ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>