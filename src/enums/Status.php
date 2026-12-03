<?php
namespace SpeedyDelivery\Enums;
/**
 * Statut du colis : en attente, en transit ou livré.
 */
enum Status
{
    case PENDING;
    case IN_TRANSIT;
    case DELIVERED;
}