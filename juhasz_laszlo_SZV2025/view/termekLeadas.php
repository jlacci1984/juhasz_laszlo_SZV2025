<?php
include_once("../view/base/header.php");

?>

<div class="container">
    <h1 class="main-heading">Termék felvétel szervízbe</h1>

    <form class="form" action="../controller/controller.php" method="post">
        <input type="hidden" name="termek" id="termek">

        <div class="form-group">
            <label class="form-label" for="szeriaszam">Szériaszám:</label>
            <input class="form-input" type="text" max="50" name="szeriaszam" id="szeriaszam" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="gyarto">Gyártó:</label>
            <input class="form-input" type="text" max="50" name="gyarto" id="gyarto" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="tipus">Típus:</label>
            <input class="form-input" type="text" max="50" name="tipus" id="tipus" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="nev">Név:</label>
            <input class="form-input" type="text" max="50" name="nev" id="nev" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="telefonszam">Telefonszám:</label>
            <input class="form-input" type="text" max="50" name="telefonszam" id="telefonszam" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">Email:</label>
            <input class="form-input" type="text" max="50" name="email" id="email" required>
        </div>
        <div class="form-submit">
            <button type="submit" class="button-submit">
                <svg class="button__icon" viewBox="0 0 34.7163912799 33.4350009649">
                    <g
                        style="fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 2px;">
                        <polygon
                            points="20.6844359446 32.4350009649 33.7163912799 1 1 10.3610302393 15.1899978903 17.5208901631 20.6844359446 32.4350009649" />
                        <line x1="33.7163912799" y1="1" x2="15.1899978903" y2="17.5208901631" />
                    </g>
                </svg>
                Rögzítés!
            </button>
        </div>
    </form>

</div>
<<?php

    include_once("../view/base/footer.php");
