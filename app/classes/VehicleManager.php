<?php

require_once 'VehicleBase.php';
require_once 'VehicleActions.php';
require_once 'FileHandler.php';

class VehicleManager extends VehicleBase implements VehicleActions
{
    use FileHandler;

    public function addVehicle($data)
    {
        $file_data = $this->readFile();
        $file_data[] = $data;
        $this->writeFile($file_data);
    }

    public function editVehicle($id, $data)
    {
        $vehicles = $this->readFile();
        if (isset($vehicles[$id])) {
            $vehicles[$id] = $data;
            $this->writeFile($vehicles);
        }
    }

    public function deleteVehicle($id)
    {
        $vehicles = $this->readFile();
        if ($vehicles[$id]) {
            array_splice($vehicles, $id, 1);
            $this->writeFile($vehicles);
        }
    }

    public function getVehicles()
    {
        return $this->readFile();
    }

    // Implement abstract method
    public function getDetails()
    {

    }
}
