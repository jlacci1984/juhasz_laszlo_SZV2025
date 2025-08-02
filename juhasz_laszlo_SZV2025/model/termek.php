<?php
class Termek
{
    private string $szeriaszam;
    private string $gyarto;
    private string $tipus;
    private DateTime $leadasDatuma;
    private string $statusz;
    private DateTime $utolsoStatuszVal;

    //konstruktor
    public function __construct(string $szeriaszam, string $gyarto, string $tipus, DateTime $leadasDatuma, string $statusz, DateTime $utolsoStatuszVal)
    {
        $this->setSzeriaszam($szeriaszam);
        $this->setGyarto($gyarto);
        $this->setTipus($tipus);
        $this->setLeadasDatuma($leadasDatuma);
        $this->setStatusz($statusz);
        $this->setUtolsoStatuszVal($utolsoStatuszVal);
    }

    //getterek
    public function getSzeriaszam(): string
    {
        return $this->szeriaszam;
    }
    public function getGyarto(): string
    {
        return $this->gyarto;
    }
    public function getTipus(): string
    {
        return $this->tipus;
    }
    public function getLeadasDatuma(): DateTime
    {
        return $this->leadasDatuma;
    }
    public function getStatusz(): string
    {
        return $this->statusz;
    }
    public function getUtolsoStatuszVal(): DateTime
    {
        return $this->utolsoStatuszVal;
    }

    //setterek 
    public function setSzeriaszam(string $szeriaszam): void
    {
        if (strlen(trim($szeriaszam)) > 0) {
            $this->szeriaszam = $szeriaszam;
        } else {
            throw new InvalidArgumentException("A megadott szeriaszam ervenytelen!");
        }
    }
    public function setGyarto(string $gyarto): void
    {
        if (strlen(trim($gyarto)) > 0) {
            $this->gyarto = $gyarto;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setTipus(string $tipus): void
    {
        if (strlen(trim($tipus)) > 0) {
            $this->tipus = $tipus;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setLeadasDatuma(DateTime $leadasDatuma): void
    {
        $this->leadasDatuma =  $leadasDatuma;
    }
    public function setStatusz(string $statusz): void
    {
        if (strlen(trim($statusz)) > 0) {
            $this->statusz = $statusz;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setUtolsoStatuszVal(DateTime $utolsoStatuszVal): void
    {
        $this->utolsoStatuszVal = $utolsoStatuszVal;
    }
}
