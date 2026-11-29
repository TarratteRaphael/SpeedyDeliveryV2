<?php
/**
* Véhicule de la flotte : porte des colis, consomme de l'énergie et peut être conduit par un livreur habilité.
*/
abstract class Vehicle
{
    protected string $registration;
    protected float $maxLoadKg;
    protected int $energyLevel;
    protected float $currentLoad;
    protected ?DeliveryPerson $assignedDeliveryPerson;
    /** @var Package[] */
    protected array $cargo;

    /**
    * Crée un véhicule vide, à pleine énergie et sans livreur affecté.
    *
    * @param string $registration Immatriculation du véhicule
    * @param float  $maxLoadKg    Capacité maximale de chargement en kg
    */
    public function __construct(string $registration, float $maxLoadKg)
    {
        $this->registration = $registration;
        $this->maxLoadKg = $maxLoadKg;
        $this->energyLevel = 100;
        $this->currentLoad = 0.0;
        $this->assignedDeliveryPerson = null;
        $this->cargo = [];
    }
}