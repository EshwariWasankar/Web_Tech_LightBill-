<?php
?>

<!DOCTYPE html>
<html>

<head>

<title>Electricity Billing System</title>

<style>

*{
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#667eea,#764ba2);
    padding:30px;

}


.container{

    max-width:550px;
    margin:auto;
    background:white;
    padding:35px;
    border-radius:20px;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.25);

}


h1{

    text-align:center;
    color:#333;
    font-size:30px;

}


.subtitle{

    text-align:center;
    color:#777;
    margin-bottom:30px;

}


label{

    font-weight:600;
    color:#444;

}


input,textarea{

    width:100%;
    padding:14px;
    margin:8px 0 20px;

    border-radius:10px;
    border:2px solid #ddd;

    font-size:15px;

}


input:focus,textarea:focus{

    outline:none;
    border-color:#667eea;

}


textarea{

    height:90px;
    resize:none;

}


input[type="submit"]{

    width:100%;
    padding:15px;

    background:linear-gradient(
        90deg,#ff512f,#dd2476
    );

    color:white;

    border:none;
    border-radius:12px;

    font-size:18px;
    font-weight:bold;

    cursor:pointer;

}


input[type="submit"]:hover{

    transform:translateY(-3px);

}


.bill{

    margin-top:30px;

    padding:25px;

    background:#f8f9ff;

    border-radius:15px;

    border-left:8px solid #ff512f;

}


.bill h2{

    text-align:center;
    color:#ff512f;

}


.amount{

    margin-top:15px;

    background:#111827;

    color:white;

    padding:15px;

    border-radius:10px;

    text-align:center;

    font-size:25px;

    font-weight:bold;

}


@media(max-width:600px){

    body{

        padding:15px;

    }


    .container{

        padding:20px;

    }


    h1{

        font-size:24px;

    }

}


</style>

</head>


<body>


<div class="container">


<h1>⚡ POWER BILL SYSTEM</h1>

<p class="subtitle">
Automated Electricity Consumption Calculator
</p>



<form method="post">


<label>Customer Name</label>

<input type="text" 
name="name"
placeholder="Enter name"
required>



<label>Address</label>

<textarea 
name="address"
placeholder="Enter address"
required></textarea>



<label>Units Consumed</label>

<input type="number"
name="units"
placeholder="Enter units"
required>



<input type="submit"
name="calculate"
value="GENERATE BILL">


</form>



<?php


if(isset($_POST['calculate'])){


// Database connection
include "dbconnect.php";


$name = $_POST['name'];
$address = $_POST['address'];
$units = $_POST['units'];



/* Bill Calculation */


if($units <= 50)
{

    $bill = $units * 3.5;

}

else if($units <= 150)
{

    $bill = (50*3.5) + (($units-50)*4);

}

else if($units <= 250)
{

    $bill = (50*3.5) + (100*4) + (($units-150)*5.2);

}

else
{

    $bill = (50*3.5) + (100*4) + (100*5.2) + (($units-250)*6.5);

}



/* Insert data into database */


$sql = "INSERT INTO bills(name,address,units,amount)
VALUES('$name','$address','$units','$bill')";


$result = mysqli_query($conn,$sql);


if(!$result)
{
    echo "Database Error: ".mysqli_error($conn);
}
else
{
    echo "Data saved successfully";
}



/* Display Bill */


echo "

<div class='bill'>

<h2>⚡ BILL GENERATED</h2>

<b>Customer:</b> $name <br><br>

<b>Address:</b> $address <br><br>

<b>Consumption:</b> $units Units


<div class='amount'>

₹ $bill

</div>


</div>

";


}



?>


</div>


</body>

</html>