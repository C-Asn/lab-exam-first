<?php

$name = "";
$previous = "";
$current = "";
$type = "";
$error = "";
$result = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" || $_SERVER["REQUEST_METHOD"] == "GET") {


    $data = $_SERVER["REQUEST_METHOD"] == "POST" ? $_POST : $_GET;

    $name = htmlspecialchars($data["name"]);
    $previous = floatval($data["previous"]);
    $current = floatval($data["current"]);
    $type = $data["type"];

 
    if ($current < $previous) {
        $error = "Invalid Reading: Current reading cannot be lower than previous.";
    } else {

        $usage = $current - $previous;


        if ($usage <= 200) {
            $rate = 10.00;
        } else {
            $rate = 15.00;
        }

        $total = $usage * $rate;

      
        if ($type == "Commercial") {
            $total += 500;
        }


        $result = "
            <h3>Bill Summary</h3>
            <p><strong>Consumer Name:</strong> $name</p>
            <p><strong>Customer Type:</strong> $type</p>
            <p><strong>Usage:</strong> $usage kWh</p>
            <p><strong>Rate per kWh:</strong> ₱" . number_format($rate, 2) . "</p>
            <p><strong>Total Bill:</strong> ₱" . number_format($total, 2) . "</p>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f0f9f4;
     padding: 30px;
}
.container {
    width: 400px;
    margin: auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #2e8b57;
}
input, select {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}
button {
    width: 100%;
    padding: 8px;
    background-color: #2e8b57;
    color: white;
    border: none;
    cursor: pointer;
}
.btn-get {
    background-color: #3b7ddd;
}
.error {
    color: red;
    font-weight: bold;
}
.result {
    margin-top: 15px;
    background: #e8f5e9;
    padding: 10px;
    border-radius: 5px;
}
    </style>
</head>
<body>

    <div class="container">
    <h2>Eco-Friendly Electric Bill App</h2>

    <form method="post">
        <label for="type">Consumer Name:</label>
        <input type="text" name="name" placeholder="Consumer Name" required>
        <br>
        <label for="type">Previous Reading:</label>
        <input type="number" name="previous" placeholder="Previous Reading (kWh)" required>
        <br>
        <label for="type">Current Reading:</label>
        <input type="number" name="current" placeholder="Current Reading (kWh)" required>
        <br>
        <label for="type">Consumer Type:</label>
        <select name="type" required>
            <option value="Residential">Residential</option>
            <option value="Commercial">Commercial</option>
        </select>

        <button type="submit">Calculate Bill</button>
    </form>

    <br>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <?php if ($result != "") { ?>
        <div class="result">
            <?php echo $result; ?>
        </div>
    <?php } ?>

</div>

        
</body>
</html>
