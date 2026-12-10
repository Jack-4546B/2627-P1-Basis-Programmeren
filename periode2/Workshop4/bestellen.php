<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BaardaKleding</title>
    <link rel="stylesheet" href="css/style.css">
</head>
    <style>
        body {
            background-color: #080808;
            color: #fff;
        }
    </style>

<h2>Bestellen kleding</h2>

<form class="formulier" id="bestelformulier" action="dankje.php" method="post">

</form>
<div class="veld">
    <label for="voornaam">Voornaam</label>
    <input form="bestelformulier" type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Hector" required>
</div>

<div class="veld">
    <label for="achternaam">Achternaam</label>
    <input form="bestelformulier" type="text" id="achternaam" name="achternaam" required>
</div>

<div class="veld">
    <label for="email">E-mailadres</label>
    <input form="bestelformulier" type="email" id="email" name="email" required>
</div>

<div class="veld">
    <label for="aantal">Aantal</label>
    <input form="bestelformulier" type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
</div>

<div class="veld">
    <label for="maat">Maat</label>
    <select form="bestelformulier" id="maat" name="maat" required>
        <option value="">Kies een maat</option>
        <option value="Baby">Baby</option>
        <option value="Tiener">Tiener</option>
        <option value="Jong volwassen">Jong volwassen</option>
        <option value="Volwassen">Volwassen</option>

    </select>
</div>

<div class="veld vinkje"></div>
    <input form="bestelformulier" type="checkbox" id="voorwaarden" name="voorwaarden" required>
    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
</div>


      <button type="submit" form="bestelformulier" class="knop">Bestellen</button>

<p>Meer weten over baardagamen? Kijk op <a href="https://nl.wikipedia.org/wiki/Baardagame" target="_blank">Wikipedia</a>.</p>

</body>
</html>