<?php
// src/Contracts/UrgentisteServiceContract.php
namespace Cnrph\Shared\Contracts;

use Cnrph\Shared\Dtos\Urgentistes\UrgentisteDto;
use Cnrph\Shared\Dtos\Urgentistes\FiltreUrgentistesDto;

interface UrgentisteServiceContract 
{
    public function getUrgentistesActifs(FiltreUrgentistesDto $filtre): array;
}
