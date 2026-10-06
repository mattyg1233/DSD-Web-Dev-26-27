<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
</head>
<body>
    <h1>register page</h1>
    <form action="scripts/insertData.php" method="post">
        <label for="">username</label>
        <input type="text" name="susername" id="susername">

        <label for="">password</label>
        <input type="password" name="spassword" id="spassword">

        <button type="submit" class="bg-blue-500">submit</button>
    </form>
</body>
</html>
