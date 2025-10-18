<?php
function studentlist($name,$faculty,$semester,$year)
{?>

<div>class="studentinfo">
<h1><b>student list information</b></h1>
<hr>
<h3>STUDENT NAME:
    <strong>
  <?php echo$name?>
    </strong>
</h3>
<h3>FACULTY NAME:
    <strong>
   <?php echo$faculty?>
    </strong>
</h3>
<h3>CURRENT SEMESTER:
    <strong>
   <?php echo$semester?>
    </strong>
</h3>
</div>
<?php
}

 ?>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student information page</title>
</head>
<body>
    <?php
    studentlist("NAIMA ABDULAAHI","computer",7,2025);
    studentlist("amiiro osmaan","business",5,2023);
    studentlist("cawil ahmed","health",9,20220);
    studentlist("ahmed macalin","computer",7,2025);
    ?>

    
</body>
</html>