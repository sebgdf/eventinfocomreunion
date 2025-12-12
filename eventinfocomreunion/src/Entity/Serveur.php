<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\ApiResource;

#[ORM\Entity(repositoryClass:"App\Repository\ServeurRepository")]
#[ORM\Table(name: 'server')]
#[ApiResource]
class Serveur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['server:read', 'command:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['server:read', 'command:read'])]
    private string $name;

    // stocke la commande shell exacte à exécuter, e.g. "sudo systemctl restart apache2"
    #[ORM\Column(type: 'text')]
    #[Groups(['server:read', 'command:read'])]
    private string $addrip;

    #[ORM\Column(type: 'text')]
    #[Groups(['server:read', 'command:read'])]
    private string $sshprivatekeypath;

    #[ORM\Column(type: 'text')]
    #[Groups(['server:read', 'command:read'])]
    private string $sshdefaultuser;

    #[ORM\Column(type: 'text', nullable:true)]
    #[Groups(['server:read', 'command:read'])]
    private string $sshdefaultpassword;

    #[ORM\Column(type: 'integer')]
    #[Groups(['server:read', 'command:read'])]
    private int $sshdefaultport;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['server:read', 'command:read'])]
    private bool $production = false;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['server:read', 'command:read'])]
    private bool $preproduction = false;

   

    #[ORM\Column(type: 'boolean')]
    #[Groups(['server:read', 'command:read'])]
    private bool $vpn = false;


    #[ORM\Column(type: 'text', nullable:true)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $vpnuser= null;

    #[ORM\Column(type: 'text', nullable:true)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $vpnpassword= null;

    #[ORM\Column(type: 'text')]
    #[Groups(['server:read', 'command:read'])]
    private string $vpnconfigfile;

    #[ORM\Column(type: 'text', nullable:true)]
    #[Groups(['server:read', 'command:read'])]
    private ?string $foldername= null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    protected ?Lieu $position;

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getAddrip(): string { return $this->addrip; }
    public function setAddrip(string $addrip): self { $this->addrip = $addrip; return $this; }

    public function isPreproduction(): bool { return $this->preproduction; }
    public function setPreproduction(bool $preproduction): self { $this->preproduction = $preproduction; return $this; }

    /**
     * Get the value of commandes
     */ 
    public function getCommandes()
    {
        return $this->commandes;
    }

    /**
     * Set the value of commandes
     *
     * @return  self
     */ 
    public function setCommandes($commandes)
    {
        $this->commandes = $commandes;

        return $this;
    }

    /**
     * Get the value of configurations
     */ 
    public function getConfigurations()
    {
        return $this->configurations;
    }

    /**
     * Set the value of configurations
     *
     * @return  self
     */ 
    public function setConfigurations($configurations)
    {
        $this->configurations = $configurations;

        return $this;
    }

    /**
     * Get the value of sshprivatekeypath
     */ 
    public function getSshprivatekeypath()
    {
        return $this->sshprivatekeypath;
    }

    /**
     * Set the value of sshprivatekeypath
     *
     * @return  self
     */ 
    public function setSshprivatekeypath($sshprivatekeypath)
    {
        $this->sshprivatekeypath = $sshprivatekeypath;

        return $this;
    }

    /**
     * Get the value of sshdefaultpassword
     */ 
    public function getSshdefaultpassword()
    {
        return $this->sshdefaultpassword;
    }

    /**
     * Set the value of sshdefaultpassword
     *
     * @return  self
     */ 
    public function setSshdefaultpassword($sshdefaultpassword)
    {
        $this->sshdefaultpassword = $sshdefaultpassword;

        return $this;
    }

    /**
     * Get the value of sshdefaultport
     */ 
    public function getSshdefaultport()
    {
        return $this->sshdefaultport;
    }

    /**
     * Set the value of sshdefaultport
     *
     * @return  self
     */ 
    public function setSshdefaultport($sshdefaultport)
    {
        $this->sshdefaultport = $sshdefaultport;

        return $this;
    }

    /**
     * Get the value of sshdefaultuser
     */ 
    public function getSshdefaultuser()
    {
        return $this->sshdefaultuser;
    }

    /**
     * Set the value of sshdefaultuser
     *
     * @return  self
     */ 
    public function setSshdefaultuser($sshdefaultuser)
    {
        $this->sshdefaultuser = $sshdefaultuser;

        return $this;
    }

    /**
     * Get the value of production
     */ 
    public function getProduction()
    {
        return $this->production;
    }

    /**
     * Set the value of production
     *
     * @return  self
     */ 
    public function setProduction($production)
    {
        $this->production = $production;

        return $this;
    }

    /**
     * Get the value of vpn
     */ 
    public function getVpn()
    {
        return $this->vpn;
    }

    /**
     * Set the value of vpn
     *
     * @return  self
     */ 
    public function setVpn($vpn)
    {
        $this->vpn = $vpn;

        return $this;
    }

    /**
     * Get the value of vpnuser
     */ 
    public function getVpnuser()
    {
        return $this->vpnuser;
    }

    /**
     * Set the value of vpnuser
     *
     * @return  self
     */ 
    public function setVpnuser($vpnuser)
    {
        $this->vpnuser = $vpnuser;

        return $this;
    }

    /**
     * Get the value of vpnpassword
     */ 
    public function getVpnpassword()
    {
        return $this->vpnpassword;
    }

    /**
     * Set the value of vpnpassword
     *
     * @return  self
     */ 
    public function setVpnpassword($vpnpassword)
    {
        $this->vpnpassword = $vpnpassword;

        return $this;
    }

    /**
     * Get the value of vpnconfigfile
     */ 
    public function getVpnconfigfile()
    {
        return $this->vpnconfigfile;
    }

    /**
     * Set the value of vpnconfigfile
     *
     * @return  self
     */ 
    public function setVpnconfigfile($vpnconfigfile)
    {
        $this->vpnconfigfile = $vpnconfigfile;

        return $this;
    }

    /**
     * Get the value of foldername
     */ 
    public function getFoldername()
    {
        return $this->foldername;
    }

    /**
     * Set the value of foldername
     *
     * @return  self
     */ 
    public function setFoldername($foldername)
    {
        $this->foldername = $foldername;

        return $this;
    }

   
}
