<!DOCTYPE html>
<html>
<head>
    <title>Bubble Sort in PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f3f7;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 30px;
        }

        form {
            background: #fff;
            width: 400px;
            margin: 30px auto;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
        }

        input[type="text"], select {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .output {
            width: 400px;
            margin: 20px auto;
            background: #e9f5e9;
            border: 2px solid #b6e2b6;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .output h3 {
            margin-top: 0;
            color: #2e7d32;
        }

        .output p {
            font-size: 16px;
            color: #333;
        }
    </style>
</head>
<body>
    <h2>Bubble Sort Program</h2>

    <form method="post">
        <label>Enter numbers (comma separated):</label><br>
        <input type="text" name="numbers" placeholder="e.g. 9, 2, 7, 4, 3" required><br>

        <label>Sort Order:</label><br>
        <select name="order">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
        </select><br>

        <input type="submit" value="Sort Array">
    </form>

    <?php
    // Function for Bubble Sort
    function bubbleSort($arr, $order = "asc") {
        $n = count($arr);
        $swapCount = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $shouldSwap = false;

                if ($order == "asc" && $arr[$j] > $arr[$j + 1]) {
                    $shouldSwap = true;
                } elseif ($order == "desc" && $arr[$j] < $arr[$j + 1]) {
                    $shouldSwap = true;
                }

                if ($shouldSwap) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                    $swapCount++;
                }
            }
        }

        return [$arr, $swapCount];
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numbers = $_POST["numbers"];
        $order = $_POST["order"];

        // Convert input string to array
        $arr = array_map('intval', explode(',', $numbers));
        $original = $arr;

        // Call bubbleSort function
        list($sorted, $swaps) = bubbleSort($arr, $order);

        // Display results in styled box
        echo "<div class='output'>";
        echo "<h3>Results:</h3>";
        echo "<p><strong>Original Array:</strong> [" . implode(", ", $original) . "]</p>";
        echo "<p><strong>Sorted (" . htmlspecialchars($order) . "):</strong> [" . implode(", ", $sorted) . "]</p>";
        echo "<p><strong>Total Swaps:</strong> " . $swaps . "</p>";
        echo "</div>";
    }
    ?>
</body>
</html>
