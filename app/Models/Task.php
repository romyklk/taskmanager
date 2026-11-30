<?php 

declare(strict_types=1);
namespace App\Models;

use App\Models\Database;

class Task
{
    private int $id;
    private string $titre;
    private string $description;
    private string $status;
    private string $date_echeance;
    private string $priorite;


    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of titre
     */ 
    public function getTitre()
    {
        return $this->titre;
    }

    /**
     * Set the value of titre
     *
     * @return  self
     */ 
    public function setTitre($titre)
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * Get the value of description
     */ 
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set the value of description
     *
     * @return  self
     */ 
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get the value of status
     */ 
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set the value of status
     *
     * @return  self
     */ 
    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get the value of date_echeance
     */ 
    public function getDate_echeance()
    {
        return $this->date_echeance;
    }

    /**
     * Set the value of date_echeance
     *
     * @return  self
     */ 
    public function setDate_echeance($date_echeance)
    {
        $this->date_echeance = $date_echeance;

        return $this;
    }

    /**
     * Get the value of priorite
     */ 
    public function getPriorite()
    {
        return $this->priorite;
    }

    /**
     * Set the value of priorite
     *
     * @return  self
     */ 
    public function setPriorite($priorite)
    {
        $this->priorite = $priorite;

        return $this;
    }
}
