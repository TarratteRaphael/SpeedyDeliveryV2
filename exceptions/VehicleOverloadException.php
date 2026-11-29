<?php

/**
* Levée quand le poids cumulé des colis dépasse la capacité maximale du véhicule.
*/
class VehicleOverloadException extends LogisticsException
{
    private float $maxLoadKg;
    private float $attemptedLoadKg;

    /**
    * @param float $maxLoadKg       Capacité maximale du véhicule en kg
    * @param float $attemptedLoadKg Poids total qu'on a tenté de charger en kg
    */
    public function __construct(float $maxLoadKg, float $attemptedLoadKg)
    {
        $message = 'Le véhicule ne peut pas transporter ' . $attemptedLoadKg . ' sa capacité maximale est de ' . $maxLoadKg . 'kg.';
        parent::__construct($message);
        $this->maxLoadKg = $maxLoadKg;
        $this->attemptedLoadKg = $attemptedLoadKg;
    }

    public function getMaxLoadKg(): float
    {
        return $this->maxLoadKg;
    }

    public function getAttemptedLoadKg(): float
    {
        return $this->attemptedLoadKg;
    }

}