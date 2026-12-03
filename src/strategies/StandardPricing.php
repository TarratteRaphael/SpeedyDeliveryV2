<?php
namespace SpeedyDelivery\Strategies;

use SpeedyDelivery\Merchandise\Package;

/**
* Tarif standard : 1,25 € par kilomètre, plus 0,50 € par kilogramme.
*/
class StandardPricing implements PricingStrategy
{
 
    /**
    * Calcule le coût de livraison au tarif standard.
    *
    * @param float   $distanceKm Distance du trajet en kilomètres
    * @param Package $package    Colis à livrer
    *@return float Coût de la livraison en euros
    */
        public function calculateCost(float $distanceKm, Package $package): float
        {
            return $distanceKm * 1.25 + $package->getTotalWeight() * 0.5 ;
        }
}