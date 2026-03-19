<?php
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Restauro</title>
        <link href="views/res/style_1.css" rel="stylesheet" type="text/css"/>
    </head>
    <body>
        <div class="navbar">
            <?php if(isset($_SESSION['aid'])){ ?>
            <ul class="left-nav">
                <a href="timeline.php">
                    <li class="logo">&nbsp;</li>
                </a>
                <a href="timeline.php">
                    <li>socmed</li></a>
                </a>
            </ul>
           
            <ul class="right-nav">
                <a href="profile.php">
                 
                <li>Alfee Restauro</li>
                </a>
                <a href ="models/logout_account.php">
                <li>logout</li>
                </a>
            </ul>
            <?php }else{ ?>
             <ul class="left-nav">
                 <a href="login.php">
                    <li class="logo">&nbsp;</li>
                </a>
                 <a href="login.php">
                      <li>socmed</li></a>
                     
             </ul>
                
            <ul class="right-nav">
                <a href="login.php">
                 
                    <li>Login</li></a>
                </a>
                <a href ="index.php">
                    <li>Signup</li></a>
                </a>
            </ul>
            <?php } ?>
        </div>


