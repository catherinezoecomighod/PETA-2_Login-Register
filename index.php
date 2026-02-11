<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Document</title>
</head>
<body style= "background: linear-gradient(135deg, #ffb6c1, #f6acae);">
    
    <?php
      if(isset($_POST["submit"])){
        $_SESSION['name'] = $_POST['fullname'];
        $_SESSION['age'] = $_POST['age'];
        $_SESSION['citizen'] = $_POST['citizenship'];
        $_SESSION['grade'] = $_POST['gradeLevel'];
        $_SESSION['sex'] = $_POST['sex'];
        $_SESSION['address'] = $_POST['address'];
        $_SESSION['email'] = $_POST['email'];
        $_SESSION['password'] = $_POST['password'];
    }
    ?>
   
   <center>

   <h1>ミ★ Register ★彡</h1>
   <form method="post">

       <input type="text" name="fullname" placeholder="Enter your full name: ">
       <input type="number" name="age" placeholder="Enter your age: ">
       <select name="citizenship">
             <option value="">Select your citizenship</option>
             <option value="Afghan">Afghan</option>
             <option value="Argentinian">Argentinian</option>
             <option value="Australian">Australian</option>
             <option value="Bolivian">Bolivian</option>
             <option value="Brazilian">Brazilian</option>
             <option value="Cambodian">Cambodian</option>
             <option value="Canadian">Canadian</option>
             <option value="Chilean">Chilean</option>
             <option value="Chinese">Chinese</option>
             <option value="Colombian">Colombian</option>
             <option value="Costa Rican">Costa Rican</option>
             <option value="Cuban">Cuban</option>
             <option value="Dominican">Dominican</option>
             <option value="Ecuadorian">Ecuadorian</option>
             <option value="Egyptian">Egyptian</option>
             <option value="Salvadorean">Salvadorean</option>
             <option value="English">English</option>
             <option value="Estonian">Estonian</option>
             <option value="Ethopian">Ethopian</option>
             <option value="French">French</option>
             <option value="German">German</option>
             <option value="Greek">Greek</option>
             <option value="Guatemalan">Guatemalan</option>
             <option value="Haitian">Haitian</option>
             <option value="Honduran">Honduran</option>
             <option value="Indonesian">Indonesian</option>
             <option value="Israel">Israel</option>
             <option value="Italian">Italian</option>
             <option value="Japanese">Japanese</option>
             <option value="Jordanian">Jordanian</option>
             <option value="Korean">Korean</option>
             <option value="Laotian">Laotian</option>
             <option value="Latvian">Latvian</option>
             <option value="Lithuanian">Lithuanian</option>
             <option value="Malaysian">Malaysian</option>
             <option value="Mexican">Mexican</option>
             <option value="New Zealander">New Zealander</option>
             <option value="Nicaraguan">Nicaraguan</option>
             <option value="Panamanian">Panamanian</option>
             <option value="Peruvian">Peruvian</option>
             <option value="Filipino">Filipino</option>
             <option value="Polish">Polish</option>
             <option value="Portuguese">Portuguese</option>
             <option value="Puerto Rican">Puerto Rican</option>
             <option value="Romanian">Romanian</option>
             <option value="Russian">Russian</option>
             <option value="Saudi">Saudi</option>
             <option value="Spanish">Spanish</option>
             <option value="Taiwanese">Taiwanese</option>
             <option value="Thai">Thai</option>
             <option value="Turkish">Turkish</option>
             <option value="Ukrainian">Ukrainian</option>
             <option value="American">American</option>
             <option value="Venezuelan">Venezuelan</option>
             <option value="Vietnamese">Vietnamese</option>

       </select>

       <select name="gradeLevel">
        <option value="">Select your Grade Level</option>
        <option value="11">Grade 11</option>
        <option value="12">Grade 12</option>
       </select>

       <select name="sex">
        <option value="">Select your sex</option>
        <option value="Male">MALE</option>
        <option value="Female">FEMALE</option>
       </select>

       <input type="text" name="address" placeholder="Enter your address: ">
       <input type="email" name="email" placeholder="Enter your email: ">
       <input type="password" name="password" placeholder="Enter your password: ">

       <br>
       <br>`

       <input type="submit" name="submit">

    </form>

       <hr>

       <?php 
        if(isset($_POST['login-submit'])){
            $login_email = $_POST['login-email'];
            $login_password = $_POST['login-password'];

            $stored_email = $_SESSION['email'];
            $stored_password = $_SESSION['password'];

            if($login_email === $stored_email && $login_password === $stored_password) {
                $remarks = "Login successful!";
            }
            else {
                $remarks = "Login failed!!";
            }
        }
       ?>


       <h1>ミ★ Login ★彡</h1>
       <br>
       <form method="post">
            <input type="email" name="login-email" placeholder="Enter your email: ">
            <input type="password" name="login-password" placeholder="Enter your password: ">
            <input type="submit" name="login-submit">
       </form>

       <br>
       <br>

       <h2>
          <?= $remarks ?>
       </h2>
   </center>

</body>
</html>