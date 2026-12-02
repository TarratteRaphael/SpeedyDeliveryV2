<?php

namespace SpeedyDelivery\Fleet;
/**
* Contrat des véhicules à énergie électrique, qui se rechargent sur batterie.
*/
interface Rechargeable
{
    /**
    * Recharge la batterie du véhicule.
    */
    public function rechargeBattery(): void;
}