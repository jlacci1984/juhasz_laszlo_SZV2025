<?php
include_once("../model/abKezelo.php");
include_once("../model/kapcsolattarto.php");
include_once("../model/termek.php");



// Controller

function szervizOsszesitoView(): void
{
    $t = abKezelo::termekLekerdezes();
    include_once("../view/szervizOsszesito.php");
}

function termekLeadasView(): void
{
    include_once("../view/termekLeadas.php");
}

function errorView(): void
{
    include_once("../view/error.php");
}


function main()
{
    if (array_key_exists("termek", $_POST)) {
        $nev =  explode(" ", $_POST["nev"]);
        if (count($nev) > 2) {
            $nev[2] = $nev[2];
        } else {
            $nev[2] = "";
        }

        $k = new Kapcsolattarto(
            $_POST["szeriaszam"],
            explode(" ", $_POST["nev"])[0],
            explode(" ", $_POST["nev"])[1],
            $nev[2],
            $_POST["telefonszam"],
            $_POST["email"]
        );

        $t = new Termek(
            $_POST["szeriaszam"],
            $_POST["gyarto"],
            $_POST["tipus"],
            new DateTime(),
            "beerkezett",
            new DateTime()
        );

        ABKezelo::kapcsolattartoFelvitel($k);
        ABKezelo::termekFelvitel($t);
        termekLeadasView();
    } else {
        if (!array_key_exists("oldal", $_GET)) {
            $oldal = "szervizOsszesito";
        } else {
            $oldal = $_GET["oldal"];
        }

        switch ($oldal) {
            case "szervizOsszesito":
                szervizOsszesitoView();
                break;
            case "termekLeadas":
                termekLeadasView();
                break;
            default:
                errorView();
                break;
        }
    }
}

main();
