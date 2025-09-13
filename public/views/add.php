<?php

include './header.php';
require_once '../../app/classes/VehicleManager.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleManager = new VehicleManager('', '', '', '');

    $data = [
        'name' => $_POST['name'],
        'type' => $_POST['type'],
        'price' => $_POST['price'],
        'image' => $_POST['image'],
    ];

    $vehicleManager->addVehicle($data);

    header('Location: ../index.php');
    exit;
}

?>

<div class="container my-4">
    <h1>Add Vehicle</h1>
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="mb-3">
            <label class="form-label">Vehicle Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Vehicle Type</label>
            <input type="text" name="type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Vehicle</button>
    </form>
    <div class="mt-4"><a href="../index.php" class="btn btn-success mb-4">Back to Vehicle Listing</a></div>
</div>

</body>
</html>