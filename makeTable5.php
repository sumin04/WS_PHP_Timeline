<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>makeTable 1 ~ 5</title>
    <link rel="stylesheet" href="table.css">
</head>
<body>
    <?php
    function makeTable($type, $ST, $ET){
        $str = "";
        $width = 5 * 160;
        if ($type == "B") $width += 160;
        elseif ($type == "C"){
            $width += 160;
            $width += 160;
        }

        $str .= "<table width =" . $width . ">" . "<br>";
        $str .= "<colgroup>";
        for ($i = 0; $i < 5; $i++) $str .= "<col width = 160>";
        if ($type == "B") $str .= "<col width = 160>";
        elseif ($type == "C"){
            $str .= "<col width = 160>";
            $str .= "<col width = 160>";
        }
        $str .= "</colgroup>";

        $str .= "<tr>";
        $str .= "<th>시간</th>";
        if($type == "C"){
            $str .= "<th>일</th>";
        }
        $str .= "<th>월</th><th>화</th><th>수</th><th>목</th><th>금</th>";
        if ($type == "B") $str .= "<th>토</th>";
        elseif ($type == "C")$str .= "<th>토</th>";
        $str .= "</tr>";
        for ($j = $ST; $j < $ET; $j++){
            $str .= "<tr>";
            $str .= "<td align=center>" . $j . ":00 ~ " . ($j + 1) . ":00</td>";

            for ($i = 0; $i < 5; $i++) $str .= "<td></td>";
            if ($type == "B") $str .= "<td></td>";
            elseif($type == "C"){
                $str .= "<td></td>";
                $str .= "<td></td>";
            }
            $str .= "</tr>";
        }
        $str .= "</table>";
        return $str;
    }
    ?>

    <?php
        $type = $_GET['type']; // A = 월 ~ 금, B = 월 ~ 토, C = 월 ~ 일
        $ST = $_GET['start'];
        $ET = $_GET['end'];

        echo makeTable($type, $ST, $ET);
    ?>
</body>
</html>