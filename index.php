<?php 
session_start();

include 'includes/header.php';
require_once 'includes/config.php';



if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>
    <div class="container mt-5 bg-light p-5 rounded shadow p-3 mb-5 bg-body-tertiary rounded">
        <h1 class="mb-4">Welcome, Mr/Ms <?= htmlspecialchars($_SESSION['first_name']); ?>! </h1>
        <p class="text-justify">Activity sa ADDASYS sabi</p>
    </div>

<?php
include 'includes/footer.php';
?>