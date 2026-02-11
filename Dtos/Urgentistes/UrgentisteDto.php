<?php
namespace Cnrph\Shared\Dtos\Urgentistes;

class UrgentisteDto 
{
    public function __construct(
        public string $id,
        public string $nom,
        public float $heures_mois,
        public ?string $specialite = null
    ) {}
}
