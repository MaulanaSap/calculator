<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 20px;
            width: 320px;
        }
        .display {
            background: #222;
            color: #fff;
            font-size: 2rem;
            text-align: right;
            border: none;
            width: 100%;
            height: 60px;
            border-radius: 10px;
            margin-bottom: 15px;
            padding: 10px;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            background: #f3f3f3;
            border: none;
            border-radius: 10px;
            padding: 20px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #dcdcdc;
        }
        .operator {
            background: #5563DE;
            color: white;
        }
        .operator:hover {
            background: #3a47c6;
        }
        .equal {
            grid-column: span 2;
            background: #00b894;
            color: white;
        }
        .equal:hover {
            background: #009973;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <form method="post" action="">
            <?php
                $display = $_POST['display'] ?? '';
                if(isset($_POST['btn'])){
                    $btn = $_POST['btn'];

                    if($btn == 'C') {
                        $display = "";
                    } else if($btn == '=') {
                        // evaluasi dari string ke numeric
                        try {
                            $display = eval('return '.$display.';'); //Menhitung string(return 2+2;)
                        } catch (Throwable $e) {
                            $display = 'Error';
                        }
                    } else {
                        $display .= $btn;
                        echo $display;
                    }
                    
                }
            ?>
            <input type="text" name="display" class="display" readonly value="<?php echo $display ?? ''; ?>">


            <div class="buttons">
                <button type="submit" value="7" name="btn">7</button>
                <button type="submit" value="8" name="btn">8</button>
                <button type="submit" value="9" name="btn">9</button>
                <button type="submit" value="/" name="btn" class="operator">/</button>

                <button type="submit" value="4" name="btn">4</button>
                <button type="submit" value="5" name="btn">5</button>
                <button type="submit" value="6" name="btn">6</button>
                <button type="submit" value="*" name="btn" class="operator">*</button>

                <button type="submit" value="1" name="btn">1</button>
                <button type="submit" value="2" name="btn">2</button>
                <button type="submit" value="3" name="btn">3</button>
                <button type="submit" value="-" name="btn" class="operator">-</button>

                <button type="submit" value="0" name="btn">0</button>
                <button type="submit" value="." name="btn">.</button>
                <button type="submit" value="C" name="btn" class="operator">C</button>
                <button type="submit" value="+" name="btn" class="operator">+</button>

                <button type="submit" value="=" name="btn" class="equal">=</button>
            </div>
        </form>
    </div>

</body>
</html>
