<?php

include './header.php';
require_once '../../app/classes/VehicleManager.php';

$id = $_GET['id'];

$vehicleManager = new VehicleManager('', '', '', '');
$vehicle = $vehicleManager->getVehicles()[$id];

if ($id === null || empty($vehicle)) {
    header('Location: ../index.php');
    exit;
}

?>

<div class="container my-4">
    <h1 class="mb-5">View Vehicle</h1>
    <div class="card p-4">
        <div class="row">
            <div class="col-6">
                <div><img class="w-100" src="<?php echo $vehicle['image']; ?>" alt="<?php echo $vehicle['name']; ?>">
                </div>
            </div>
            <div class="col-6">
                <h3><?php echo $vehicle['name']; ?></h3>
                <div class="mb-2"><strong>Type: </strong><?php echo $vehicle['type']; ?></div>
                <div><strong>Price: </strong>$<?php echo $vehicle['price']; ?></div>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <a href="../index.php" class="btn btn-success mb-4">Back to Vehicle Listing</a>
    </div>
</div>

</body>
</html>