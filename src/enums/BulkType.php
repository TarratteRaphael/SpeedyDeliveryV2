<?php
namespace SpeedyDelivery\Enums;
/**
 * Forme sous laquelle une matière première est transportée en vrac : liquide, solide ou gaz.
 */
enum BulkType
{
    case LIQUID;
    case SOLID;
    case GAS;
}