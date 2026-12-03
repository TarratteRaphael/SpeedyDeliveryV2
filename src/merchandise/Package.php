<?php
namespace SpeedyDelivery\Merchandise;
use SpeedyDelivery\Enums\Status;

class Package 
{
    private string $idPackage;
    private Merchandise $merchandise;
    private bool $isFragile;
    private Status $status;

    /**
     * Crée un colis en attente à partir d'une marchandise.
     *
     * @param string      $idPackage   Identifiant du colis
     * @param Merchandise $merchandise Marchandise contenue (matière première ou produit manufacturé)
     * @param bool        $isFragile   true si le colis est fragile
     */
    public function __construct(string $idPackage, Merchandise $merchandise, bool $isFragile)
    {
        $this->idPackage = $idPackage;
        $this->merchandise = $merchandise;
        $this->isFragile = $isFragile;
        $this->status = Status::PENDING;
    }

     /**
     * Retourne le poids total du colis en kilogrammes.
     */
    public function getTotalWeight(): float
    {
        return $this->merchandise->getWeightKg();
    }

     /**
     * Retourne la marchandise contenue dans le colis.
     */
    public function getMerchandise(): Merchandise
    {
        return $this->merchandise;
    }
    public function markAsDelivered(): void
    {
        $this->status = Status::DELIVERED;
    }

    /**
     * Indique si le colis est fragile.
     */
    public function isFragile(): bool
    {
        return $this->isFragile = true;
    }
    

}