<?php
namespace SpeedyDelivery\Exceptions;
use SpeedyDelivery\Enums\Authorization;
/**
* Levée quand le livreur affecté n'a pas l'habilitation requise pour le véhicule.
*/
class MissingAuthorizationException extends LogisticsException
{
    private Authorization $requiredAuthorization;

    /**
    * @param Authorization $requiredAuthorization Habilitation qui manque au livreur
    */
    public function __construct(Authorization $requiredAuthorization)
    {
        $message = 'Le livreur n\'a pas la bonne habilitation: ' . $requiredAuthorization->name . ' est requis.' ;
        parent::__construct($message);
        $this->requiredAuthorization = $requiredAuthorization;
    }

    /**
    * Retourne l'habilitation requise.
    */
    public function getRequiredAuthorization(): Authorization
    {
        return $this->requiredAuthorization;
    }
}