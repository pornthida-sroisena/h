<?php
    session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>พรธิดา สร้อยเสนา (กิ๊ก)</title>
</head>

<body>
<h1>a.php</h1>

<?php
 $_SESSION['name'] = "พรธิดา สร้อยเสนา"."<br>";
 $_SESSION['nickname'] ="กิ๊ก"."<br>";

 echo $_SESSION['nickname'];
 echo $_SESSION['name'];

?>
</body>
</html>
