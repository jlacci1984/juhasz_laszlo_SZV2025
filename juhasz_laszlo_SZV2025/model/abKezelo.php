<?php

include_once("kapcsolattarto.php");
include_once("termek.php");
include_once("termekKapcsolattarto.php");

class ABKezelo
{
    public static function kapcsolattartoFelvitel(Kapcsolattarto $k): void
    {
        $con = new mysqli("127.0.0.1", "root", "", "vizsga");
        $stmt = $con->prepare("INSERT INTO `kapcsolattarto` VALUES (? ,?, ?, ?, ?, ?);");


        $tAzonosito = $k->gettAzonosito();
        $vnev = $k->getVnev();
        $knev = $k->getKnev();
        $unev = $k->getUnev();
        $telszam = $k->getTelszam();
        $email = $k->getEmail();


        $stmt->bind_param("ssssss",  $tAzonosito, $vnev, $knev, $unev, $telszam, $email);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function termekFelvitel(termek $t): void
    {
        $con = new mysqli("127.0.0.1", "root", "", "vizsga");
        $stmt = $con->prepare("INSERT INTO `szervizelttermek` VALUES (?, ?, ?, ?, ?, ?);");

        $szeriaszam = $t->getSzeriaszam();
        $gyarto = $t->getGyarto();
        $tipus = $t->getTipus();
        $leadasDatuma = $t->getLeadasDatuma()->format('Y-m-d');
        $statusz = $t->getStatusz();
        $utolsoStatuszVal = $t->getUtolsoStatuszVal()->format('Y-m-d');



        $stmt->bind_param("ssssss", $szeriaszam, $gyarto, $tipus, $leadasDatuma, $statusz, $utolsoStatuszVal);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function termekLekerdezes(): array
    {
        $con = new mysqli("127.0.0.1", "root", "", "vizsga");
        $stmt = $con->prepare("SELECT * FROM `szervizelttermek` ORDER BY `szervizelttermek`.`statusz` ASC;");
        $stmt->execute();
        $stmt->bind_result($szeriaszam, $gyarto, $tipus, $leadasDatuma, $statusz, $utolsoStatuszVal);
        $termekek = [];

        while ($stmt->fetch()) {
            $t = new Termek($szeriaszam, $gyarto, $tipus, new DateTime($leadasDatuma), $statusz, new DateTime($utolsoStatuszVal));
            $termekek[] = $t;
        }


        $stmt->close();
        $con->close();
        return $termekek;
    }
}
