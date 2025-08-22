<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator App</title>
</head>
<style>
    * {
        font-family: sans-serif;
    }

    .container {
        display: flex;
        height: 550px;
        width: 100%;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        background-color: blueviolet;
    }

    form input[type="text"] {
        height: 20px;
        border: none;
        display: block;
        border-bottom: 2px solid crimson;
        font-size: 25px;
        outline: none;
        border: 100px;

    }

    form input[type="text"]:hover {
        border-bottom: 2px solid blue;

    }

    select {
        width: 250px;
        height: 40px;
        font-size: 20px;
    }

    button {
        width: 250px;
        height: 50px;
        font-size: 20px;
        background-color: burlywood;
        border: none;
        outline: none;
        cursor: pointer;
        box-shadow: grey 12px 1px;
    }

    .ho {
        position: absolute;
        top: 10px;
        left: 35%;

    }

    .answer {
        color: black;
        font-size: 30px;
    }

    .footer {
        position: relative;
        left: 550px;
    }
</style>

<body>
    <h2 class="ho">PHP Calculator</h2>
    <div class="container">
        <form action="" class="GET">
            <div class="answer">

                <?php
                if (isset($_GET['submit'])) {
                    $result1 = $_GET['num1'];
                    $result2 = $_GET['num2'];
                    $operator = $_GET['operator'];
                    switch ($operator) {
                        case "None":
                            echo "You need to select a Method!!";
                            break;
                        case "Add":
                            echo $result1 + $result2;
                            break;
                        case "Substract":
                            echo $result1 - $result2;
                            break;
                        case "Multiply":
                            echo $result1 * $result2;
                            break;
                             case "Divide":
                            echo $result1 / $result2;
                            break;
                    }
                }







                ?>

            </div>
            <br>
            <br>
            <input type="text" name="num1" placeholder="Enter First Number">
            <br>
            <br>
            <input type="text" name="num2" placeholder="Enter Second Number">
            <br>
            <br>
            <select name="operator" id="" class="id">
                <option>None</option>
                <option>Add</option>
                </option>
                <option>Substract</option>
                <option>Multiply</option>
                <option>Divide</option>
            </select>
            <br><br><br>
            <button type="submit" value="submit" name="submit">Calculate</button>
        </form>
    </div>
    <h4 class="footer">Made With by Denuwan</h4>
</body>

</html>