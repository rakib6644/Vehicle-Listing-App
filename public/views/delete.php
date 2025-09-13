<?php

include './header.php';
require_once '../../app/classes/VehicleManager.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['confirm'];

    $vehicleManager = new VehicleManager('', '', '', '');
    $vehicle = $vehicleManager->getVehicles()[$id];

    if (!$vehicle) {
        header('Location: ../index.php');
        exit;
    }

    $vehicleManager->deleteVehicle($id);
    header('Location: ../index.php');
    exit;
}
?>

<div class="container my-4">
    <h1>Delete Vehicle</h1>
    <p>Are you sure you want to delete <strong></strong>?</p>
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <button type="submit" name="confirm" value="<?php echo $id; ?>" class="btn btn-danger">Yes, Delete</button>
        <a href="../index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>