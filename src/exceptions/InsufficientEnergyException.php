<?php 
namespace SpeedyDelivery\Exceptions;
/**
* Levée quand le niveau d'énergie d'un véhicule est insuffisant pour parcourir la distance demandée.
*/
class InsufficientEnergyException extends LogisticsException
{
    private int $energyLevel;
    private int $requiredEnergyLevel;

    /**
    * @param int $requiredEnergyLevel Niveau d'énergie nécessaire pour le trajet
    * @param int $energyLevel         Niveau d'énergie actuel du véhicule
    */
    public function __construct(int $requiredEnergyLevel, int $energyLevel) 
    {
        $message = 'Le véhicule n\'a pas assez d\'énergie, il lui reste ' . $energyLevel . '%, et a besoin de ' . $requiredEnergyLevel . '%.';
        parent::__construct($message);
        $this->energyLevel = $energyLevel;
        $this->requiredEnergyLevel = $requiredEnergyLevel;
    }

    /**
    * Retourne le niveau d'énergie actuel du véhicule.
    */
    public function getEnergyLevel(): int 
    {
        return $this->energyLevel;
    }

    /**
    * Retourne le niveau d'énergie nécessaire pour le trajet.
    */
    public function getRequiredEnergyLevel(): int 
    {
        return $this->requiredEnergyLevel;
    }
}
