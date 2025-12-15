<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Leb5 BMI</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background-color: rgba(0,0,0,0.6);
            padding: 30px 40px;
            border-radius: 12px;
            width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        h2 {
            text-align: center;
            color: #4fc3f7;
        }
        p {
            margin: 8px 0;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4fc3f7;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "<div class='card'>";
    echo "<h2>Please fill in information from the form.</h2>";
    echo "<a href='/2567webapp/Leb5/bmi_form.php'>Go back to information</a>";
    echo "</div>";
    exit();
}


function calculateBMI($weight, $heightCm){
    $heightM = $heightCm / 100;
    return $weight / ($heightM * $heightM);
}

function bmiResult($bmi) {
    if ($bmi < 18.5) {
        return "Underweight";
    } elseif ($bmi < 23) {
        return "Normalweight";
    } elseif ($bmi < 25) {
        return "Chubby";
    } elseif ($bmi < 30) {
        return "Weight above the norm";
    } 
}


$name   = $_POST['fullname'];
$day    = $_POST['day'];
$month  = $_POST['month'];
$years   = $_POST['years'];
$weight = $_POST['weight'];
$height = $_POST['height'];

$currenYears = date("Y");
$age = $currenYears - $years;


$bmi = calculateBMI($weight, $height);
$result = bmiResult($bmi);
?>

<div class="card">
    <h2>Calculation results BMI</h2>

    <p><b>Name:</b> <?= htmlspecialchars($name) ?></p>
    <p><b>Birth:</b> <?= "$day / $month / $years" ?></p>
    <p><b>Age: </b><?= $age ?></p>
    <p><b>Weight:</b> <?= $weight ?> kg.</p>
    <p><b>Height:</b> <?= $height ?> cm.</p>
    <p><b>BMI:</b> <?= number_format($bmi, 2) ?></p>
    <p><b>Evaluation:</b> <?= $result ?></p>

    <a href="/2567webapp/Leb5/bmi_form.php">Recalculate</a>
</div>

</body>
</html>
