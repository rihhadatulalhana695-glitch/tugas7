<table border='1'>
    <th>No</th>
    <th>Nama</th>
    
<?php
$aku = 1;
while ($aku < 6) {
  echo "
    <tr>
        <th>".$aku."</th>
        <th>Si anu".$aku."</th>
    </tr>
";
$aku++;
}
?>
</table>