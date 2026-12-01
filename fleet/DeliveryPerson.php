<?php 
namespace SpeedyDelivery\Fleet;
use SpeedyDelivery\Enums\Authorization;
/**
* Livreur identifié par un matricule et disposant d'une liste d'habilitations.
*/
class DeliveryPerson
{
    private string $registrationNumber;
    private string $name;
    /** @var Authorization[] */
    private array $authorizations;

    /**
    * @param string          $registrationNumber Matricule du livreur
    * @param string          $name               Nom du livreur
    * @param Authorization[] $authorizations     Habilitations que possède le livreur
    */
    public function __construct(string $registrationNumber, string $name, array $authorizations)
    {
        $this->registrationNumber = $registrationNumber;
        $this->name = $name;
        $this->authorizations = $authorizations;
    }

    /**
    * Retourne le matricule du livreur.
    */
    public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    /**
    * Retourne le nom du livreur.
    */
    public function getName(): string
    {
        return $this->name;
    }

    /**
    * Indique si le livreur possède une habilitation donnée.
    *
    * @param Authorization $authorization Habilitation à vérifier
    * @return bool true si le livreur la possède
    */
    public function hasAuthorization(Authorization $authorization): bool
    {
        return in_array($authorization, $this->authorizations, true);
    }
}
