<!DOCTYPE html>
<html>
<body>
<h2>Factorical of a Number</h2>
<form method="post">
  Enter a number:
  <input type="number" name="num" required>
  <input type="submit" name="submit" value="Find Factorical">
</form>
<?php
if(isset($_POST['submit']))
{
    $n=$_POST['num'];
    $fact=1;
    for($i=1; $i<=$n; $i++)
    {
      $fact=$fact*$i;
   }
   echo "Factorical of $n is :$fact";
}
?>
</body>
</html> 

