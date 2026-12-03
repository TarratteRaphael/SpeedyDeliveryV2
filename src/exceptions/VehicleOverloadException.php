<?php
namespace SpeedyDelivery\Exceptions;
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
        $message = 'Le véhicule ne peut pas transporter ' . $attemptedLoadKg . 'kg, sa capacité maximale est de ' . $maxLoadKg . 'kg.';
        parent::__construct($message);
        $this->maxLoadKg = $maxLoadKg;
        $this->attemptedLoadKg = $attemptedLoadKg;
    }

    /**
    * Retourne la capacité maximale du véhicule en kilogrammes.
    *
    */
    public function getMaxLoadKg(): float
    {
        return $this->maxLoadKg;
    }

    /**
    * Retourne le poids que l'on a tenté de charger en kilogrammes.
    *
    */
    public function getAttemptedLoadKg(): float
    {
        return $this->attemptedLoadKg;
    }

}