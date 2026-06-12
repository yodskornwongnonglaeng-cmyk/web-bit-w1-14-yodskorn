<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg">

        <div class="card-header bg-primary text-white text-center">
            <h2>งานที่ 1 ยศกร วงหนองแลง BIT.2/5 เลขที่ 14</h2>
        </div>

        <div class="card-body">

            <div class="text-center mb-4">
                <a href="while.php" class="btn btn-warning btn-lg">
                    While Loop
                </a>
            </div>

            <form action="" method="get">

                <div class="mb-3">
                    <label class="form-label">
                        เลขแม่สูตรคูณ
                    </label>

                    <input type="number"
                           name="num"
                           class="form-control"
                           placeholder="กรอกตัวเลข">
                </div>

                <button type="submit" class="btn btn-success">
                    คำนวณ
                </button>

            </form>

            <?php

            if(isset($_GET["num"])){

                $num = $_GET["num"];

                echo "<hr>";

                echo "<h3 class='text-center text-primary'>
                        สูตรคูณแม่ $num
                      </h3>";

                echo "<div class='mt-4 fs-5'>";

                for($i=1; $i<=12; $i++){

                    echo $num . " x " . $i . " = " . ($num * $i) . "<br>";

                }

                echo "</div>";
            }

            ?>

        </div>

        <div class="card-footer text-center text-muted">
            PHP For Loop
        </div>

    </div>

</div>

</body>
</html>