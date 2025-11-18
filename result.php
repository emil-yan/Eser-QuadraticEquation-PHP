<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calculation Result</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f9; padding: 20px; display: flex; justify-content: center; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        .result-box { background-color: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }
        h2 { color: #333; }
        .highlight { font-size: 24px; color: #007bff; font-weight: bold; }
        .nature { font-weight: bold; color: #555; }
        a { text-decoration: none; color: white; background-color: #6c757d; padding: 10px 20px; border-radius: 5px; display: inline-block; }
        a:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="container">
    <h2>Calculation Result</h2>

    <?php
    // Check if the form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get inputs
        $a = $_POST['a'];
        $b = $_POST['b'];
        $c = $_POST['c'];

        // Calculate Discriminant: b^2 - 4ac
        $discriminant = ($b * $b) - (4 * $a * $c);

        // Determine the nature of the roots
        if ($discriminant > 0) {
            $nature = "Two distinct real roots";
        } elseif ($discriminant == 0) {
            $nature = "One real root (repeated)";
        } else {
            $nature = "Two complex (imaginary) roots";
        }
    ?>

    <div class="result-box">
        <p>For inputs: <strong>a=<?php echo $a; ?>, b=<?php echo $b; ?>, c=<?php echo $c; ?></strong></p>
        <hr>
        <p>The Discriminant ($D$) is:</p>
        <div class="highlight"><?php echo $discriminant; ?></div>
        <br>
        <p class="nature">Nature: <?php echo $nature; ?></p>
    </div>

    <?php
    } else {
        echo "<p>No data submitted.</p>";
    }
    ?>

    <a href="index.php">Calculate Another</a>
</div>

</body>
</html>