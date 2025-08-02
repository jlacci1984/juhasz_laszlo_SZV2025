<?php

include_once("../model/kapcsolattarto.php");
include_once("../model/termek.php");

class termekKapcsolattarto
{

    private Kapcsolattarto $k;
    private Termek $t;

    //konstruktor
    public function __construct(Kapcsolattarto $k, Termek $t)
    {
        $this->k = $k;
        $this->t = $t;
    }

    //getterek
    public function getKapcsolattarto(): Kapcsolattarto
    {
        return $this->k;
    }
    public function getTermek(): Termek
    {
        return $this->t;
    }
}
