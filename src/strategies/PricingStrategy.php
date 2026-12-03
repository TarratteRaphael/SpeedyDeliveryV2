<?php

interface PricingStrategy
{
    public function calculateCost(float $distanceKm, Package $package): float;
}