<?php
include("header.php");
include("sidebar.php");
?>

<div class="col-md-10 p-4">

    <div class="card shadow">

        <div class="card-body">

            <h2>Administrator Profile</h2>

            <hr>

            <label>Name</label>
            <input type="text"
                class="form-control mb-3"
                value="John Administrator">

            <label>Email</label>
            <input type="email"
                class="form-control mb-3"
                value="admin@gmail.com">

            <label>Position</label>
            <input type="text"
                class="form-control mb-3"
                value="System Administrator">

            <label>Password</label>
            <input type="password"
                class="form-control mb-3">

            <button class="btn btn-primary">
                Save Changes
            </button>

        </div>

    </div>

</div>

<?php
include("footer.php");
?>