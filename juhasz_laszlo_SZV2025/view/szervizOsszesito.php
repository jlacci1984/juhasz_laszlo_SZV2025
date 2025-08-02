<?php
include_once("../view/base/header.php");
include_once("../controller/controller.php");

?>

<div class="container">
    <h1 class="main-heading">Szervíz összesítő</h1>
    <table class="content-table">
        <thead>
            <tr>
                <th>Szériaszám</th>
                <th>Gyártó</th>
                <th>Típus</th>
                <th>Leadás Dátuma</th>
                <th>Státusz</th>
                <th>Utolsó státusz változás</th>
            </tr>
        </thead>
        <tbody id="torzs">
            <?php


            $color = "rgba(21, 116, 179, 0.69)";

            for ($i = 0; $i < count($t); $i++) {

                $statusz = $t[$i]->getStatusz();

                switch ($statusz) {
                    case "beerkezett":
                        $color = "rgba(21, 116, 179, 0.69)";
                        break;
                    case "hibafeltaras":
                        $color = "rgba(223, 24, 24, 0.69)";
                        break;
                    case "alkatreszBeszerzes":
                        $color = "rgba(241, 140, 24, 0.69)";
                        break;
                    case "javitas":
                        $color = "rgba(180, 19, 145, 0.69)";
                        break;
                    case "kesz":
                        $color = "rgba(42, 145, 33, 0.69)";
                        break;
                }

                if (($t[$i]->getUtolsoStatuszVal()->format('Y/m/d') === date('Y/m/d')) || ($statusz != "kesz")) {
                    print('<tr style="background-color :' . $color . ';" >');
                    print("<td>" . $t[$i]->getSzeriaszam() . "</td>");
                    print("<td>" . $t[$i]->getGyarto() . "</td>");
                    print("<td>" . $t[$i]->getTipus() . "</td>");
                    print("<td>" . $t[$i]->getLeadasDatuma()->format('Y-h-d') . "</td>");
                    print("<td><a>" . $t[$i]->getStatusz() . "</a></td>");
                    //echo ('<td><a class="button" href="http://localhost/juhasz_laszlo_SZV2025/controller/controller.php?folyamat=modositas&szeriaszam=' . $t[$i]->getSzeriaszam() . '">' . $t[$i]->getStatusz() . '</a></td>');
                    print("<td>" . $t[$i]->getUtolsoStatuszVal()->format('Y-m-d') . "</td>");
                    print("</tr>");
                }
            }

            ?>
        </tbody>
    </table>
</div>



<?php

include_once("../view/base/footer.php");
