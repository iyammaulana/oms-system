<?php

namespace App\Interfaces;

use App\Models\Shipment;

interface ShipmentRepositoryInterface
{
    public function create(array $data): Shipment;
}