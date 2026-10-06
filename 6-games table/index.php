<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="6-games table\viewgames.php">veiw</a>
    <form action="scripts\insertdata.php" method="post">
        <article>Game name</article>
        <input type="text" name="sgamename" id="gamename"> 

        <article>platform</article>
        <select name="splatform" id="splatform">
            <option value="1">steam</option>
            <option value="2">ps</option>
            <option value="3">xbox</option>
            <option value="4">switch</option>
        </select>

        <article>genre</article>
        <select name="sgenre" id="sgenre">
            <option value="1">fps</option>
            <option value="2">rpg</option>
            <option value="3">rougelike</option>
            <option value="4">platformer</option>
            <option value="5">soulslike</option>
            <option value="6">simulator</option>
        </select>

        <article>RealeseYear</article>
        <input type="year" name="srealeseyear" id="srealeseyear">

        <article>Cost</article>
        <input type="text" name="scost" id="scost">

        <article>Age rateing</article>
        <input type="number" max=18 min=0 name="sagerateing" id="sagerateing">

        <button type="submit"> submit </button>


    </form>
</body>
</html>