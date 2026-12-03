<?php
namespace SpeedyDelivery\Enums;
/**
 * Habilitation (permis ou licence) qu'un livreur peut posséder.
 */
enum Authorization
{
    case LICENSE_B;
    case HEAVY_GOODS_LICENSE;
    case DRONE_LICENSE;
    case BULK_HANDLING;
}