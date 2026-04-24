<?php
//[[2, 4, 6], [8, 10, 12], [14, 16, 18], [20, 22, 24]]
echo "<hr>";
echo "<hr>";
$arr = [];
$k = 2;
for ($i = 0; $i <= 4; $i++) {
    for ($j = 0; $j <= 3; $j++) {
        $arr[$i][$j] = $k;
        $k += 2;
    }
}
print_r($arr);

//	[[[1, 2], [3, 4]], [[5, 6], [7, 8]]]
echo "<hr>";
echo "<hr>";
$arr3 = [];
$d = 1;
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        for ($k = 0; $k <2; $k++) {
              $arr3[$i][$j][$k] = $d;
        $d++;
       
        }
          
    }
}
echo json_encode($arr3, JSON_PRETTY_PRINT);
