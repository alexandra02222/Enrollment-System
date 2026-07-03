<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
?>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="col-md-10 p-4">

    <h2>Dashboard</h2>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Students</h5>
                    <h2>150</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Courses</h5>
                    <h2>12</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Teachers</h5>
                    <h2>25</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Subjects</h5>
                    <h2>40</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-5">
        <div class="card-body">

            <h4>Recent Students</h4>

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>2024001</td>
                        <td>Juan Dela Cruz</td>
                        <td>BSIT</td>
                        <td>4</td>
                    </tr>

                    <tr>
                        <td>2024002</td>
                        <td>Maria Santos</td>
                        <td>BSTM</td>
                        <td>2</td>
                    </tr>

                    <tr>
                        <td>2024003</td>
                        <td>Pedro Cruz</td>
                        <td>BSHM</td>
                        <td>3</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</div>

<?php
include("footer.php");
?>