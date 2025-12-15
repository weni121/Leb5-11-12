<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Lab5 BMI</title>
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
        background-color: rgba(0, 0, 0, 0.6);
        padding: 30px 40px;
        border-radius: 12px;
        width: 400px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #4fc3f7;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: none;
        margin-bottom: 15px;
        font-size: 14px;
    }

    input[type="submit"],
    input[type="reset"],
    button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
    }

    input[type="submit"], button {
        background-color: #2196f3;
        color: white;
    }

    input[type="submit"]:hover,
    button:hover {
        background-color: #1976d2;
    }

    input[type="reset"] {
        background-color: #555;
        color: white;
    }

    p {
        margin: 8px 0;
        font-size: 15px;
    }

    a {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #4fc3f7;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>
    <div class="card">
        <h2>Calculate Body Mass Index  (BMI)</h2>

        <form action="bmi_show.php" method="post">
            <label>Name</label>
            <input type="text" name="fullname" required>

            <label>Birth</label>
            <input type="number" name="day" placeholder="D" required>
            <input type="number" name="month" placeholder="M" required>
            <input type="number" name="years" placeholder="Y" required>

            <label>Weight (kg.)</label>
            <input type="number" step="0.1" name="weight" required>

            <label>Height (cm.)</label>
            <input type="number" step="0.1" name="height" required>

            <input type="submit" value="Calculate BMI">
            <input type="reset" value="Clear">
        </form>
    </div>
</body>

</html>
