<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiFilter; 
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use Symfony\Component\Serializer\Annotation\Groups;
#[ORM\Entity]
#[ApiResource]
// Ajout du filtre de recherche pour la propriété 'eventname'
#[ApiFilter(SearchFilter::class, properties: ['eventname' => 'partial'])]
class Eventtype
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $eventname;


    
    public function getId(): ?int
    {
        return $this->id;
    }


    /**
     * Get the value of eventname
     */ 
    public function getEventname()
    {
        return $this->eventname;
    }

    /**
     * Set the value of eventname
     *
     * @return  self
     */ 
    public function setEventname($eventname)
    {
        $this->eventname = $eventname;

        return $this;
    }
}
