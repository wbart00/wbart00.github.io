<?php
header("content-type: application/json; charset=utf-8");
$name=isset($_POST['name']) ? $_POST['name'] : "";
$email=isset($_POST['email']) ? $_POST['email'] : "";
$subject=isset($_POST['subject']) ? $_POST['subject'] : "";
$message=isset($_POST['message']) ? $_POST['message'] : "";
if($name && $email && $subject && $message){
 $headers = "MIME-Version: 1.0\r\nContent-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit";
 $message_body="You got a message! \n";
 $message_body.="Name: $name\n";
 $message_body.="E-mail: $email\n";
 $message_body.="Subject: $subject\n\n";
 $message_body.=$message;
 if(mail("info@bartoszwitas.pl","Message from bartoszwitas.pl",$message_body,$headers)){
 $json=array("status"=>1,"msg"=>"<p class='status_ok'>Congratulations! Your message has been sent.</p>");
 }
 else{
 $json=array("status"=>0,"msg"=>"<p class='status_err'>**Error. Please try again.</p>"); 
 }
}
else{
 $json=array("status"=>0,"msg"=>"<p class='status_err'>**Please fill all fields before sending.</p>"); 
}
echo json_encode($json);
exit;
?>