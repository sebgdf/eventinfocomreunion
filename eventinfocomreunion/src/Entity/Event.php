<?php

namespace App\Entity;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ApiResource]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['server:read', 'command:read'])]
    private ?int $id = null;


    #[ORM\Column(type: 'text')]
    #[Groups(['server:read', 'command:read'])]
    private ?string $message;


    #[ORM\Column(name:"date")]
    #[Groups(['server:read', 'command:read'])]
    private \DateTime $eventdate;


    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $programmename;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $servername;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $url;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $username;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $level;


    #[ORM\ManyToOne(targetEntity: Eventtype::class)]
    #[ORM\JoinColumn(name: 'eventtype', referencedColumnName: 'id')]
    protected Eventtype $eventtype;

    #[ORM\Column(name:"readed")]
    #[Groups(['server:read', 'command:read'])]
    private ?bool $readed;
    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of message
     */ 
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Set the value of message
     *
     * @return  self
     */ 
    public function setMessage($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get the value of eventdate
     */ 
    public function getEventdate()
    {
        return $this->eventdate;
    }

    /**
     * Set the value of eventdate
     *
     * @return  self
     */ 
    public function setEventdate($eventdate)
    {
        $this->eventdate = $eventdate;

        return $this;
    }

    /**
     * Get the value of programmename
     */ 
    public function getProgrammename()
    {
        return $this->programmename;
    }

    /**
     * Set the value of programmename
     *
     * @return  self
     */ 
    public function setProgrammename($programmename)
    {
        $this->programmename = $programmename;

        return $this;
    }

    /**
     * Get the value of servername
     */ 
    public function getServername()
    {
        return $this->servername;
    }

    /**
     * Set the value of servername
     *
     * @return  self
     */ 
    public function setServername($servername)
    {
        $this->servername = $servername;

        return $this;
    }

    /**
     * Get the value of url
     */ 
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set the value of url
     *
     * @return  self
     */ 
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get the value of username
     */ 
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * Set the value of username
     *
     * @return  self
     */ 
    public function setUsername($username)
    {
        $this->username = $username;

        return $this;
    }
 

    /**
     * Get the value of eventtype
     */ 
    public function getEventtype()
    {
        return $this->eventtype;
    }

    /**
     * Set the value of eventtype
     *
     * @return  self
     */ 
    public function setEventtype($eventtype)
    {
        $this->eventtype = $eventtype;

        return $this;
    }

    /**
     * Get the value of readed
     */ 
    public function getReaded()
    {
        return $this->readed;
    }

    /**
     * Set the value of readed
     *
     * @return  self
     */ 
    public function setReaded($readed)
    {
        $this->readed = $readed;

        return $this;
    }

    /**
     * Get the value of level
     */ 
    public function getLevel()
    {
        return $this->level;
    }

    /**
     * Set the value of level
     *
     * @return  self
     */ 
    public function setLevel($level)
    {
        $this->level = $level;

        return $this;
    }
}
