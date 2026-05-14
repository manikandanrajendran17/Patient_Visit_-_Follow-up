<?php

include "../config/db.php";

$sql = "

SELECT

    v.*,

    p.name,

    DATEDIFF(
        v.follow_up_due,
        CURDATE()
    ) AS days_left,

    CASE

        WHEN v.follow_up_due < CURDATE()
        THEN 'Overdue'

        ELSE 'Upcoming'

    END AS followup_status

FROM visits v

LEFT JOIN patients p
ON v.patient_id = p.patient_id

ORDER BY v.follow_up_due ASC

";

$result = mysqli_query($conn, $sql);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <h3>Follow-Up Report</h3>

    <table class="table table-bordered mt-4">

        <tr>

            <th>ID</th>
            <th>Patient</th>
            <th>Visit Date</th>
            <th>Follow-Up Due</th>
            <th>Days Left</th>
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
                <?php echo $row['follow_up_due']; ?>
            </td>

            <td>
                <?php echo $row['days_left']; ?>
            </td>

            <td>

                <?php

                if($row['followup_status'] == 'Overdue'){

                    echo "

                    <span class='badge bg-danger'>

                        Overdue

                    </span>

                    ";

                }else{

                    echo "

                    <span class='badge bg-success'>

                        Upcoming

                    </span>

                    ";

                }

                ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>