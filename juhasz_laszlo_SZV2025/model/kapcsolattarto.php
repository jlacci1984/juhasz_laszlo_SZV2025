<?php
class Kapcsolattarto
{

    private string $tAzonosito;
    private string $vnev;
    private string $knev;
    private string $unev;
    private string $telszam;
    private string $email;

    //konstruktor
    public function __construct(string $tAzonosito, string $vnev, string $knev, string $unev, string $telszam, string $email)
    {

        $this->settAzonosito($tAzonosito);
        $this->setVnev($vnev);
        $this->setKnev($knev);
        $this->setUnev($unev);
        $this->setTelszam($telszam);
        $this->setEmail($email);
    }

    //getterek

    public function gettAzonosito(): string
    {
        return $this->tAzonosito;
    }
    public function getVnev(): string
    {
        return $this->vnev;
    }
    public function getKnev(): string
    {
        return $this->knev;
    }
    public function getUnev(): string
    {
        return $this->unev;
    }
    public function getTelszam(): string
    {
        return $this->telszam;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    //setterek


    public function settAzonosito(string $tAzonosito): void
    {
        if (strlen(trim($tAzonosito)) > 0) {
            $this->tAzonosito = $tAzonosito;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setVnev(string $vnev): void
    {
        if (strlen(trim($vnev)) > 0) {
            $this->vnev = $vnev;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setKnev(string $knev): void
    {
        if (strlen(trim($knev)) > 0) {
            $this->knev = $knev;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setUnev(string $unev): void
    {
        if (strlen(trim($unev)) > -1) {
            $this->unev = $unev;
        } else {
            throw new InvalidArgumentException("A megadott szeriaszam ervenytelen!");
        }
    }
    public function setTelszam(string $telszam): void
    {
        if (strlen(trim($telszam)) > 0) {
            $this->telszam = $telszam;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
    public function setEmail(string $email): void
    {
        if (strlen(trim($email)) > 0) {
            $this->email = $email;
        } else {
            throw new InvalidArgumentException("A megadott érték nem megfelelő!");
        }
    }
}
