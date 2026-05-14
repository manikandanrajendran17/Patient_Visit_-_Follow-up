<?php include "includes/header.php"; ?>

<div class="row">

    <div class="col-md-3">

        <div class="card p-4 text-center shadow-sm">

            <h5>Total Patients</h5>

            <?php

            include "config/db.php";

            $patients = mysqli_query(

                $conn,

                "SELECT COUNT(*) AS total FROM patients"

            );

            $patient_count = mysqli_fetch_assoc($patients);

            ?>

            <h2>
                <?php echo $patient_count['total']; ?>
            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card p-4 text-center shadow-sm">

            <h5>Total Visits</h5>

            <?php

            $visits = mysqli_query(

                $conn,

                "SELECT COUNT(*) AS total FROM visits"

            );

            $visit_count = mysqli_fetch_assoc($visits);

            ?>

            <h2>
                <?php echo $visit_count['total']; ?>
            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card p-4 text-center shadow-sm">

            <h5>Overdue Followups</h5>

            <?php

            $overdue = mysqli_query(

                $conn,

                "

                SELECT COUNT(*) AS total

                FROM visits

                WHERE follow_up_due < CURDATE()

                "

            );

            $overdue_count = mysqli_fetch_assoc($overdue);

            ?>

            <h2 class="text-danger">

                <?php echo $overdue_count['total']; ?>

            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card p-4 text-center shadow-sm">

            <h5>Upcoming Followups</h5>

            <?php

            $upcoming = mysqli_query(

                $conn,

                "

                SELECT COUNT(*) AS total

                FROM visits

                WHERE follow_up_due >= CURDATE()

                "

            );

            $upcoming_count = mysqli_fetch_assoc($upcoming);

            ?>

            <h2 class="text-success">

                <?php echo $upcoming_count['total']; ?>

            </h2>

        </div>

    </div>

</div>

<div class="card p-4 mt-4">

    <h3>Healthcare Mini System</h3>

    <p class="mt-3">

        This system manages:

    </p>

    <ul>

        <li>Patient Registration</li>

        <li>Visit Tracking</li>

        <li>Follow-Up Scheduling</li>

        <li>Monthly Reports</li>

        <li>Birthday Reports</li>

        <li>SQL-Based Date Calculations</li>

    </ul>

</div>

<?php include "includes/footer.php"; ?>