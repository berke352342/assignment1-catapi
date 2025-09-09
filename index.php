<?php
// We are getting data from an API 
$url = "https://api.thecatapi.com/v1/images/search";
$response = file_get_contents($url);
$data = json_decode($response, true);
$catImage = $data[0]['url'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Random Cat Generator </title>
    <link rel="stylesheet" href="style.css"> <!-- adding our css file -->
</head>

<body>
    <header>
        <h1> 🐾 Random Cat Generator </h1>
        <p> Click the button to see a new cat! </p>
    </header>

    <main>
        <div class="cat-container">
            <img src="<?php echo $catImage; ?>" alt="Random Cat" class="cat-image">
        </div>
        <form method="post">
            <button type="submit"> Get Another Cat 🐱 </button>
        </form>
    </main>

    <footer>
        <p> Created by Berke | Powered by The Cat API </p>
    </footer>

</body>
</html>
