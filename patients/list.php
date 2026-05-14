<?php

include "../config/db.php";

$sql = "

SELECT

    p.*,

    TIMESTAMPDIFF(
        YEAR,
        dob,
        CURDATE()
    ) AS age_years,

    CONCAT(

        TIMESTAMPDIFF(
            YEAR,
            dob,
            CURDATE()
        ),

        ' Years ',

        TIMESTAMPDIFF(
            MONTH,
            dob,
            CURDATE()
        ) % 12,

        ' Months'

    ) AS full_age,

    YEAR(join_date) AS join_year,

    MONTH(join_date) AS join_month,

    DAY(join_date) AS join_day,

    COUNT(v.visit_id) AS total_visits

FROM patients p

LEFT JOIN visits v
ON p.patient_id = v.patient_id

GROUP BY p.patient_id

";

$result = mysqli_query($conn, $sql);

?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">

        <h3>Patients List</h3>

        <a href="add.php"
           class="btn btn-primary">

           Add Patient

        </a>

    </div>

    <table class="table table-bordered">

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Age</th>
            <th>Full Age</th>
            <th>Join Date</th>
            <th>Total Visits</th>
            <th>Action</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            

    <tr>

        <td>
           <?php echo $row['patient_id']; ?>
        </td>

        <td>

           <a href="view.php?id=<?php echo base64_encode($row['patient_id']); ?>">

           <?php echo $row['name']; ?>

           </a>

        </td>
         
        <td>
         <?php echo $row['dob']; ?>
        </td>

        <td>
           <?php echo $row['age_years']; ?>
        </td>

        <td>
           <?php echo $row['full_age']; ?>
        </td>

        <td>

        <?php

         echo $row['join_day']
         . "-"
         . $row['join_month']
         . "-"
         . $row['join_year'];

          ?>

        </td>

        <td>
          <?php echo $row['total_visits']; ?>
        </td>

         <td>

         <a href="edit.php?id=<?php echo base64_encode($row['patient_id']); ?>"

         class="btn btn-warning btn-sm">

         Edit

         </a>

         </td>

         </tr>

        <?php } ?>

    </table>

</div>

<?php include "../includes/footer.php"; ?>