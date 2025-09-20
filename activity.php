<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Calculator</title>
    <style>
        
        h2 {
            font-size: 28px;
            font-weight: bold; 
        }
        .form-row {
            margin-bottom: 5px;
        }
        label {
            display: inline-block;
            width: 120px;
        }
        input[type=text], input[type=number] {
            padding: 6px;
            width: 200px;
        }
        input[type=submit] {
            margin-top: 10px;
            padding: 8px 16px;
        }
        .summary {
            margin-top: 20px;
            border-top: 1px solid #000;
            padding-top: 10px;
        }
        .summary p {
            font-weight: bold;
            
        }
    </style>
</head>
<body>

<h2>Student Grade Calculator</h2>

<?php

$name = "";
$math = $sci = $eng = $hist = $art = "";
$error = "";
$average = $finalGrade = $status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["student_name"];
    $math = $_POST["grade_math"];
    $sci = $_POST["grade_science"];
    $eng = $_POST["grade_english"];
    $hist = $_POST["grade_history"];
    $art = $_POST["grade_art"];

    
    if (empty($name) || $math==="" || $sci==="" || $eng==="" || $hist==="" || $art==="") {
        $error = "Error: All fields required, grades must be 65-100";
    } elseif (!is_numeric($math) || !is_numeric($sci) || !is_numeric($eng) || !is_numeric($hist) || !is_numeric($art) ||
              $math < 65 || $math > 100 ||
              $sci < 65 || $sci > 100 ||
              $eng < 65 || $eng > 100 ||
              $hist < 65 || $hist > 100 ||
              $art < 65 || $art > 100) {
        $error = "Error: All fields required, grades must be 65-100";
    } else {
       
        $total = $math + $sci + $eng + $hist + $art;
        $average = $total / 5;

        
        if ($average >= 97.5) $finalGrade = 1;
        elseif ($average >= 94.5) $finalGrade = 1.25;
        elseif ($average >= 91.5) $finalGrade = 1.5;
        elseif ($average >= 88.5) $finalGrade = 1.75;
        elseif ($average >= 85.5) $finalGrade = 2;
        elseif ($average >= 82.5) $finalGrade = 2.25;
        elseif ($average >= 79.5) $finalGrade = 2.5;
        elseif ($average >= 75.5) $finalGrade = 2.75;
        elseif ($average >= 74.5) $finalGrade = 3;
        elseif ($average >= 65) $finalGrade = 5;
        else $finalGrade = "Invalid";

        if ($finalGrade === "Invalid") {
            $status = "Invalid";
        } elseif ($finalGrade == 5) {
            $status = "Failed";
        } elseif ($finalGrade <= 3) {
            $status = "Pass";
        }
    }
}
?>

<?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

<form method="post" action="">
    <div class="form-row">
        <label>Student Name:</label>
        <input type="text" name="student_name" value="<?php echo $name; ?>">
    </div>

    <p><b>Subject grades (0-100)</b></p>

    <div class="form-row">
        <label>Mathematics:</label>
        <input type="number" name="grade_math" value="<?php echo $math; ?>">
    </div>
    <div class="form-row">
        <label>Science:</label>
        <input type="number" name="grade_science" value="<?php echo $sci; ?>">
    </div>
    <div class="form-row">
        <label>English:</label>
        <input type="number" name="grade_english" value="<?php echo $eng; ?>">
    </div>
    <div class="form-row">
        <label>History:</label>
        <input type="number" name="grade_history" value="<?php echo $hist; ?>">
    </div>
    <div class="form-row">
        <label>Art:</label>
        <input type="number" name="grade_art" value="<?php echo $art; ?>">
    </div>
    <input type="submit" value="Calculate Grade">
</form>

<?php if ($average != "" && $error == ""): ?>
    <div class="summary">
        <p>Student Name: <br><?php echo htmlspecialchars($name); ?></p>
        <p>Mathematics: <br><?php echo $math; ?></p>
        <p>Science: <br><?php echo $sci; ?></p>
        <p>English: <br><?php echo $eng; ?></p>
        <p>History: <br><?php echo $hist; ?></p>
        <p>Art: <br><?php echo $art; ?></p>

        <hr>
        <p>Summary:</p>
        <p>Average: <br> <?php echo number_format($average, 1); ?>%</p>
        <p>Letter Grade: <br> <?php echo $finalGrade; ?></p>
        <p>Status: <br><?php echo $status; ?></p>
    </div>
<?php endif; ?>

</body>
</html>
