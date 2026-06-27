<?php
// <!-- Registered Email: aryan748003@gmail.com -->

$greetResult = "";
$listResult = [];
$error = "";

try {

    // Greeting API Call
    if (isset($_GET['name']) && $_GET['name'] != "") {

        $name = htmlspecialchars($_GET['name']);

        $url = "http://localhost/mini-api/api/greet.php?name=" . urlencode($name);

        $response = file_get_contents($url);

        if ($response === FALSE) {
            throw new Exception("Greeting API failed.");
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response.");
        }

        $greetResult = $data['message'];
    }

    // Study Tips API Call
    if (isset($_GET['tips'])) {

        $url = "http://localhost/mini-api/api/list.php";

        $response = file_get_contents($url);

        if ($response === FALSE) {
            throw new Exception("Study Tips API failed.");
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response.");
        }

        $listResult = $data['tips'];
    }

} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Mini API Project</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Mini API Project</h1>

<h2>Greeting API</h2>

<form method="GET">

<input
type="text"
name="name"
placeholder="Enter your name"
required>

<button type="submit">
Get Greeting
</button>

</form>

<?php if($greetResult != "") { ?>

<div class="result">

<h3><?php echo htmlspecialchars($greetResult); ?></h3>

</div>

<?php } ?>


<hr>

<h2>Study Tips API</h2>

<form method="GET">

<input
type="hidden"
name="tips"
value="1">

<button type="submit">

Show Study Tips

</button>

</form>

<?php

if(!empty($listResult)){

echo "<ul>";

foreach($listResult as $tip){

echo "<li>" . htmlspecialchars($tip) . "</li>";

}

echo "</ul>";

}

?>

<?php

if($error != ""){

echo "<p class='error'>$error</p>";

}

?>

</div>

</body>

</html>