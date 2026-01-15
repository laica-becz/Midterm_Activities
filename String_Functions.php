<?php 
$school = "Holy Angel University";
$name = "Bianca Ellise Zepeda";
$sentence = "#Aespa is two and there can't be anyone like them#";
$games = ["Minecraft", "Valorant", "Peak", "Stardew Valley", 
"Mobile Legends", "Washing Simulator", "Roblox"];
$popped_array = array_pop($games);
$chant = "Energy energy gap!"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Built-in Functions</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Changing the Case of Characters</h2>
    <div class="table-wrapper">
    <table class="fl-table">
        <tbody>
            <tr>
                <th>Lowercase</th>
                <td><?= strtolower($school) ?></td>
                <th>Uppercase</th>
                <td><?= strtoupper($school) ?></td>
                <th>Capitalize</th>
                <td><?= ucwords($school) ?></td>
            </tr>
        </tbody>
    </table>
</div>
<h2>Couting Characters and Words</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <tbody>
            <tr>
                <th>Number of Characters</th>
                <td><?= strlen($name) ?></td>
                <th>Number of Words</th>
                <td><?= str_word_count($name) ?></td>
            </tr>
        </tbody>
    </table>
</div>
<h2>Removing and Replacing Characters</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <tbody>
            <tr>
                <th>Remove whitespaces from left</th>
                <td><?= ltrim($sentence, "#") ?></td>
                <th>Remove whitespaces from right</th>
                <td><?= rtrim($sentence, "#") ?></td>
                <th>Remove whitespaces from left and right</th>
                <td><?= trim($sentence, "#") ?></td>
                <th>String replace</th>
                <td><?= str_replace("two", "one", $sentence) ?></td>
                <th>String ireplace</th>
                <td><?= str_ireplace("Aespa", "NAEVIS", $sentence) ?></td>
                <th>String Repeat</th>
                <td><?= str_repeat($sentence, 2) ?></td>
            </tr>
        </tbody>
    </table>
</div>
<h2>Other Built-in Functions</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <tbody>
            <tr>
            <th>Checks for a key in the array</th>
            <td><?php if(array_key_exists(2, $games)) {echo "The game exists: " . $games[2]; } ?></td>
            <th>Checks for a value in the array</th>
            <td><?php if(in_array("Roblox", $games)) {echo "Roblox is in the array";} ?></td>
            <th>Number of items in the array</th>
            <td><?= count($games) ?></td>
            <th>Random item from the array</th>
            <td><?= array_rand($games) ?></td>
            <th>Position of First Match</th>
            <td><?= strpos($chant, "er") ?></td>
            <th>Matching Pattern</th>
            <td><?php if(preg_match("/g/", $chant)) {echo "There is a match"; }?></td>
            <th>Character count using mb_strlen</th>
            <td><?= mb_strlen($chant) ?></td>
            <th>First match of mb_strpos</th>
            <td><?= mb_strpos($chant, "energy") ?></td>
            <th>Pops Array</th>
            <td><?= $popped_array ?></td>
        </tr>
        </tbody>
    </table>
</div>

</body>
</html>