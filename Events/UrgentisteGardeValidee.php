<?php
namespace Cnrph\Shared\Events;

use Cnrph\Shared\Dtos\Urgentistes\UrgentisteDto;
use Illuminate\Queue\SerializesModels;

class UrgentisteGardeValidee 
{
    use SerializesModels;
    
    public function __construct(
        public UrgentisteDto $urgentiste,
        public float $heures_garde
    ) {}
}
