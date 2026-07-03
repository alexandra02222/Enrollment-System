<?php
include("header.php");
include("sidebar.php");
?>

<div class="col-md-10 p-4">

    <div class="card shadow">

        <div class="card-body">

            <h2>Add Student</h2>

            <hr>

            <label>Student ID</label>
            <input type="text" class="form-control mb-3">

            <label>First Name</label>
            <input type="text" class="form-control mb-3">

            <label>Last Name</label>
            <input type="text" class="form-control mb-3">

            <label>Email</label>
            <input type="email" class="form-control mb-3">

            <label>Contact Number</label>
            <input type="text" class="form-control mb-3">

            <label>Birthday</label>
            <input type="date" class="form-control mb-3">

            <label>Gender</label>

            <div class="mb-3">
                <input type="radio" name="gender"> Male
                <input type="radio" name="gender" class="ms-3"> Female
            </div>

            <label>Course</label>

            <select class="form-select mb-3">
                <option>BSIT</option>
                <option>BSTM</option>
                <option>BSHM</option>
                <option>BSCS</option>
            </select>

            <label>Address</label>

            <textarea class="form-control mb-3"></textarea>

            <button class="btn btn-success">
                Register Student
            </button>

            <button class="btn btn-secondary">
                Clear
            </button>

        </div>

    </div>

</div>

<?php
include("footer.php");
?>