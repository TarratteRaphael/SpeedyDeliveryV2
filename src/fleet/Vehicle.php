<?php
namespace SpeedyDelivery\Fleet;

use SpeedyDelivery\Enums\Authorization;
use SpeedyDelivery\Exceptions\InsufficientEnergyException;
use SpeedyDelivery\Exceptions\MissingAuthorizationException;
use SpeedyDelivery\Exceptions\VehicleOverloadException;
use SpeedyDelivery\Merchandise\Package;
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

    /**
    * Retourne l'habilitation qu'un livreur doit posséder pour conduire ce type de véhicule.
    */
    abstract public function getRequiredAuthorization(): Authorization;

    /**
    * Calcule l'énergie consommée pour un trajet, en pourcentage.
    *
    * @param float $distanceKm Distance du trajet en km
    * @return int Énergie consommée
    */
    abstract public function calculateConsumption(float $distanceKm): int;

    /**
    * Affecte un livreur au véhicule, à condition qu'il possède l'habilitation requise.
    *
    * @param DeliveryPerson $deliveryPerson Livreur à affecter
    * @throws MissingAuthorizationException si le livreur n'a pas l'habilitation requise
    */
    public function assignDeliveryPerson(DeliveryPerson $deliveryPerson): void
    {
            $required = $this->getRequiredAuthorization();
            
            if (!$deliveryPerson->hasAuthorization($required)) {
                throw new MissingAuthorizationException($required);
                }
                
                $this->assignedDeliveryPerson = $deliveryPerson;
    }

    /**
    * Charge un colis dans le véhicule, à condition de ne pas dépasser la capacité maximale.
    *
    * @param Package $package Colis à charger
    * @throws VehicleOverloadException si le poids cumulé dépasse la capacité maximale
    */
    public function loadPackage(Package $package): void 
    {
        if (($this->currentLoad + $package->getTotalWeight()) > $this->maxLoadKg) {
            throw new VehicleOverloadException($this->maxLoadKg, $this->currentLoad + $package->getTotalWeight());
        }
        $this->cargo[] = $package;
        $this->currentLoad += $package->getTotalWeight();
    }

    /**
    * Effectue un trajet : consomme de l'énergie si le niveau est suffisant.
    *
    * @param float $distanceKm Distance du trajet en km
    * @throws InsufficientEnergyException si l'énergie restante ne permet pas le trajet
    */
    public function makeTrip(float $distanceKm): void
    {
        $tripConsumption = $this->calculateConsumption($distanceKm);

        if ($this->energyLevel < $tripConsumption) {
            throw new InsufficientEnergyException($tripConsumption, $this->energyLevel);
        }
        $this->energyLevel -= $tripConsumption;
    }

    /**
    * Retourne le niveau d'énergie actuel du véhicule, en pourcentage.
    */
    public function getEnergyLevel(): int
    {
        return $this->energyLevel;
    }

    /**
    * Retourne le poids actuellement chargé, en kg.
    */
    public function getCurrentLoad(): float
    {
        return $this->currentLoad;
    }
}