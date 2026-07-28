<?php
session_start();

require_once "../includes/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

include "../includes/header.php";
?>

<div class="container mt-5 py-3">
    <div class="card shadow">

        <div class="card-header">
            <h3>Admin Dashboard</h3>
        </div>

        <div class="card-body">
            <a href="users.php" class="btn btn-primary m-3">Manage users</a>
            <h4>
                Welcome,
                <?= htmlspecialchars($_SESSION['first_name']); ?>!
            </h4>

            <p>You are logged in as an Administrator</p>
            <p> kunwaring ikaw talaga yung IT support tas nandito yung mga tools like Directory, Server Room, Remote Desktop, tas mga documentation hahaha </p>
        </div>

        


    </div>
</div>

<?php
include "../includes/footer.php";
?>