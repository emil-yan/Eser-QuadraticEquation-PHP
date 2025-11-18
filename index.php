<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discriminant Calculator</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f9; padding: 20px; display: flex; justify-content: center; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; background-color: #28a745; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Find the Discriminant</h2>
    <p style="text-align:center;">Equation: $ax^2 + bx + c = 0$</p>
    
    <form action="result.php" method="POST">
        <label for="a">Value of a:</label>
        <input type="number" step="any" name="a" id="a" required>

        <label for="b">Value of b:</label>
        <input type="number" step="any" name="b" id="b" required>

        <label for="c">Value of c:</label>
        <input type="number" step="any" name="c" id="c" required>

        <button type="submit">Calculate</button>
    </form>
</div>

</body>
</html>