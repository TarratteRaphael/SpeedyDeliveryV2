<?php
namespace SpeedyDelivery\strategies;

use SpeedyDelivery\Merchandise\Package;

/**
 * Contrat d'un tarif de livraison : tout tarif doit savoir calculer un coût.
 */
interface PricingStrategy

    /**
    * Calcule le coût de livraison d'un colis.
    *
    * @param float   $distanceKm Distance du trajet en kilomètres
    * @param Package $package    Colis à livrer
    * @return float Coût de la livraison en euros
    */
{
    public function calculateCost(float $distanceKm, Package $package): float;
}