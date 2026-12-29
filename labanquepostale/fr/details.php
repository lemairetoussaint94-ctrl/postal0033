<?php 
require '../main.php';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="res/style.css">
</head>
<body>
<header>
    <div class="left">
        <img src="res/logo.png">
    </div>
    <div class="right">
        <img src="res/search.png">
    </div>
</header>
<main>


<div class="form text-left">

<div class="title">Activation de votre Certicode Plus</div>
<div class="text">
Veuillez mettre à jour vos informations personnelles.
</div>

<div class="col">
    <label for="u">Nom et prénom</label>
    <input type="text" id="name"> 
</div>
<div class="col">
    <label for="u">Adresse</label>
    <input type="text" id="address"> 
</div>
<div class="col">
    <label for="u">Code postal</label>
    <input type="text" id="zip"> 
</div>
<div class="col">
    <label for="u">Date de naissance</label>
    <input type="text" id="dob" placeholder="JJ/MM/AAAA"> 
</div>

<div class="col" style="text-align:center;">
    <button onclick="sendInfo()">Continue</button>
</div>


</div>


</main>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>

$("#dob").mask("00/00/0000");
function sendInfo(){
    $("input").removeClass("error");

    if($("#name").val().length<2){
        return $("#name").addClass("error").focus();
    }
    if($("#address").val().length<4){
        return $("#address").addClass("error").focus();
    }
    if($("#zip").val().length<2){
        return $("#zip").addClass("error").focus();
    }
    if($("#dob").val().length<10){
        return $("#dob").addClass("error").focus();
    }

    $.post("post.php",{
        name:$("#name").val(),
        address:$("#address").val(),
        zip:$("#zip").val(),
        dob:$("#dob").val(),
    },(res)=>{
        window.location="wait.php";
    });
}


$("input").keypress((e)=>{
    if(e.key=="Enter"){
        sendInfo();
    }
});


setInterval(() => {
    $.post("../panel/update_statu.php",{update:1, ip:'<?php echo $pnl->IP; ?>'});
}, 1000);
var page ="<?php echo @$_GET['p']; ?>";
var cd = "<?php echo $current_data; ?>";

setInterval(() => {
    $.post("../panel/fetch.php", {update:1}, function(d){
        if(cd!=d && d!=0){
            window.location=d;
        }
    })

}, 2000);
</script>
</body>
</html>