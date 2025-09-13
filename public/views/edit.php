<?php

include './header.php';
require_once '../../app/classes/VehicleManager.php';

$id = $_GET['id'];

if ($id === null) {
    header('Location: ../index.php');
    exit;
}

$vehicleManager = new VehicleManager('', '', '', '');
$vehicle = $vehicleManager->getVehicles()[$id];

if (!$vehicle) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'type' => $_POST['type'],
        'price' => $_POST['price'],
        'image' => $_POST['image'],
    ];

    $vehicleManager->editVehicle($id, $data);

    header('Location: ../index.php');
    exit;
}

?>


<div class="container my-4">
    <h1>Edit Vehicle</h1>
    <form method="POST" action="<?php $_SERVER['PHP_SELF']; ?>">
        <div class="mb-3">
            <label class="form-label">Vehicle Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $vehicle['name']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Vehicle Type</label>
            <input type="text" name="type" class="form-control" value="<?php echo $vehicle['type']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" value="<?php echo $vehicle['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" class="form-control" value="<?php echo $vehicle['image']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Vehicle</button>
        <a href="../index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>