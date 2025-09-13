<?php
include './views/header.php';
require_once '../app/classes/VehicleManager.php';

$vehicleManager = new VehicleManager('', '', '', '');
$vehicles = $vehicleManager->getVehicles();

?>

<div class="container my-4">
    <h1>Vehicle Listing</h1>
    <a href="./views/add.php" class="btn btn-success mb-4">Add Vehicle</a>
    <div class="row">
        <!-- Loop Go here -->
        <?php
        if (count($vehicles) > 0):
            foreach ($vehicles as $id => $vehicle): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="<?php echo $vehicle['image']; ?>" class="card-img-top"
                            style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $vehicle['name']; ?></h5>
                            <p class="card-text">Type: <?php echo $vehicle['type']; ?></p>
                            <p class="card-text">Price: $<?php echo $vehicle['price']; ?></p>
                            <a href="./views/edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a>
                            <a href="./views/delete.php?id=<?php echo $id; ?>" class="btn btn-danger">Delete</a>
                            <a href="./views/view.php?id=<?php echo $id; ?>" class="btn btn-success">View</a>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
        else:
            ?>
            <h5 class="card-title">No vehicles.</h5>
        <?php endif; ?>

        <!-- Loop ends here -->
    </div>
</div>

</body>
</html>