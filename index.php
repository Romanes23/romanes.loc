<H3> HELLO PHP </H3>

<?php  //full record

$mess = "Privet";
$mess1 = "";
$tag = "H2";
$color = 'violet';
echo "<$tag style = 'color:$color;'> $mess </$tag>";

echo   $mess;
echo "<br>";

$result = isset($mess) ? "SET" : "NOT SET";
echo $result;
echo "<br>";

$result1 = isset($mess12) ? "SET" : "NOT SET";
echo $result1;
echo "<br>";

$result2 = empty($mess1) ? "empty" : "full";
echo $result2;
echo "<br>";

$result3 = empty($mess) ? "empty" : "full";
echo $result3;
echo "<br>";

unset($mess, $mess1);
$result4 = isset($mess) ? "ЖИВА" : "УБИТА";
echo $result4;
echo "<br>";

$arr = [];
$result = empty($arr) ? "array empty" : "array full";
echo $result;
echo "<br>";

$result4 = isset($arr) ? "array set" : "array unset";
echo $result4;
echo "<br>";

$result5 = gettype($arr);
echo $result5;
echo "<br>";

echo settype($result4, "bool");
echo "<br>";
echo $result4;
echo "<br>";

$mess6 = "250";
$result7 = var_dump($mess6);
echo $result7;
echo "<br>";

$result8 = settype($mess6, 'integer');
echo var_dump($mess6);
echo "<br>";

$arr1 = [1, 2, 3, 4, "name" => "Vasya"];

echo "<br>";
echo $arr1[0];
echo "<br>";
echo $arr1['name'];
echo "<br>";
$arr1[5] = 666;
echo  var_dump($arr1);
echo "<br>";

$arr1[] = 666;
echo  var_dump($arr1);
echo "<br>";

$arr1[] = 999;
echo  var_dump($arr1);
echo "<br>";

// $names= ["name1"=>"Maxim" ];
$names = ["name1" => "Maxim", "name2" => "Victor", "name3" => "Olga"];
echo  var_dump($names);
echo "<br>";
$names = ['name1' => 'Fedot', 'Nika' => 'Roman', 'name3' => 'Oleg'];
echo  var_dump($names);
echo "<br>";

$struct = [
    "PV100" => ["Maxim", "Victor", "Olga"],
    "PV200" => ["Georg", "Dima", "Sergey"],
    "PV300" => ["Ivan", "Tanya", "Matvey"],
];

echo  var_dump($struct);
echo "<br>";

foreach ($struct as $grop => $names) {
    echo "<$tag> $grop </$tag>";
    echo "<ol>"; //устанавливает нумерованный список
    foreach ($names as $name) {
        echo "<li> $name </li>";
    }
    echo "</ol>";
};

echo "<table>";
echo "<tr>"; // делаем заголовочную строку
echo "<th>_</th>"; // подвинули
for ($i = 2; $i <= 12; $i++) {
    echo "<th> $i. </th>"; // в строке формируем  заголовочные ячейки таблицы по горизонту.
};
echo "</tr>";

echo "<tr>"; // делаем рабочую строку
for ($i = 2; $i <= 12; $i++) {
    echo "<th> $i. </th>"; // в столбце формируем  заголовочные ячейки таблицы по вертикали.
    for ($j = 2; $j <= 12; $j++) {
        echo "<td>" . $i * $j . "</td>";
    }
    echo "</tr>";
};

echo "</table>";
echo "line -". __FILE__;


echo "<br>";
echo "<br>";


var_dump($GLOBALS);

$subject = 'town';

echo match ($subject) {
    'one' => 'foo',
    'town' => 'bar',
    'three' => 'baz',
    default => 'default',
}; // => bar





?>


<H2> Grope Name </H2>+
<ol>+
    <li>Name1</li>
</ol>

<style>
</style>

<table>
    <tr> <!-- обозначает строку таблицы -->
        <td>1</td> <!-- предназначен для создания одной ячейки таблицы -->
        <td>2</td> <!-- их кол-во определяет кол=во столбцов -->
    </tr>
</table>