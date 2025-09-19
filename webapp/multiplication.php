<?php
echo "<table>\n";
for ($a=1;$a<=$_POST["number"];$a++) {
    echo "<tr>\n";
    for ($b=1;$b<=$_POST["number"];$b++) {
        echo "<td>\n";
        echo $a*$b;
        echo "<br>Row: ";
        echo $a;
        echo "<br>Column: ";
        echo $b;
        echo "\n</td>\n";
    }
    echo "</tr>\n";
}
echo "</table>";
echo "<style>";
echo "tr,td{border:1px solid}\ntable{border-collapse:collapse}";
echo "</style>";
?>