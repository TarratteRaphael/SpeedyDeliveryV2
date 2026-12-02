<?php
namespace SpeedyDelivery\Fleet;


/**
* Contrat des véhicules à moteur thermique, qui se remplissent de carburant.
*/
interface InternalCombustion
{
    /**
    * Fait le plein de carburant du véhicule.
    */
    public function fillUp(): void;
}