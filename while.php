<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>While Loop</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg">

        <div class="card-header bg-primary text-white text-center">
            <h2>โปรแกรมสูตรคูณ (While Loop)</h2>
        </div>

        <div class="card-body">

            <!-- ปุ่มกลับหน้าแรก -->
            <div class="text-center mb-4">
                <a href="index.php" class="btn btn-warning btn-lg">
                     For Loop
                </a>
            </div>

            <!-- ฟอร์ม -->
            <form method="get">

                <div class="row">
                    <div class="col-md-9">
                        <input type="number"
                               name="num"
                               class="form-control"
                               placeholder="กรอกเลขแม่สูตรคูณ"
                               required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit"
                                class="btn btn-success w-100">
                            คำนวณ
                        </button>
                    </div>
                </div>

            </form>

            <?php

            if(isset($_GET["num"])){

                $num = $_GET["num"];

                echo "<hr>";

                echo "<h3 class='text-center text-primary mb-4'>
                        สูตรคูณแม่ $num
                      </h3>";

                echo "<div class='fs-5'>";

                $i = 1;

                while($i <= 12){

                    echo $num . " x " . $i . " = " . ($num * $i) . "<br>";

                    $i++;
                }

                echo "</div>";
            }

            ?>

        </div>

        <div class="card-footer text-center text-muted">
            PHP While Loop
        </div>

    </div>

</div>

</body>
</html>