<?php
namespace SpeedyDelivery\Strategies;

use SpeedyDelivery\Merchandise\Package;

class DeliveryCostCalculator
{
    private PricingStrategy $strategy;

    public function __construct(PricingStrategy $strategy)
    {
        $this->strategy =  $strategy;
    }

    public function calculate(float $distanceKm, Package $package): float
    {
        return $this->strategy->calculateCost($distanceKm, $package);
    }

     /**
    * Change le tarif utilisé pour les calculs suivants.
    *
    * @param PricingStrategy $strategy Nouveau tarif
    */
    public function setStrategy(PricingStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }
}