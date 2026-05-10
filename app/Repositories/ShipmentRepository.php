<?php

namespace App\Repositories;

use App\Interfaces\ShipmentRepositoryInterface;
use App\Models\Shipment;

class ShipmentRepository implements ShipmentRepositoryInterface
{
    public function create(array $data): Shipment
    {
        return Shipment::create($data);
    }
}