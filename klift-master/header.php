<?php
session_start();
include_once("config.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Klift - Free Bootstrap 4 Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Abril+Fatface" rel="stylesheet">
    

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
		.image-container {
			width: 100%;
			height: 150px;
			overflow: hidden;
			display: flex;
			justify-content: center;
			align-items: center;
			background-color: #f8f9fa;
		}

		.image-container img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		.custom-container {
			padding-left: 20px;
			padding-right: 20px;
		}

        #chatbot-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color:black;
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            z-index: 1000;
            width: 50px;
            height: 50px;
            font-size: 10px;
        }

        #chatbot-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        #chatbot-box {
            width: 50%;
            height: 50%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        #close-chatbot {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 14px;
            border-radius: 5px;
        }

        #chatbot-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        #customize-room-btn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background-color:#85796a;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            transition: 0.3s;
            z-index: 1001; /* Ensuring it appears above chatbot */
            display: block;
            margin-bottom: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50px;
            font-size: 10px;
            padding-top: 5px;
            margin-right: 10px;
        }

        #customize-room-btn:hover {
            background-color: #e65c00;
        }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar" style="background-color: transparent;">
      <div class="container">
        <img class="navbar-brand" style="width: 60px; height:80px;" src="./images/logo1.jpg" alt="">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="oi oi-menu"></span> Menu
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a href="index.php" class="nav-link" style="color: white;" >Home</a></li>
            <li class="nav-item"><a href="about.php" class="nav-link" style="color: white;" >About</a></li>
            <li class="nav-item"><a href="project.php" class="nav-link" style="color: white;" >Project</a></li>
            <li class="nav-item"><a href="product.php" class="nav-link" style="color: white;" >Product</a></li>
            <li class="nav-item"><a href="services.php" class="nav-link" style="color: white;" >Services</a></li>
            <li class="nav-item"><a href="cart.php" class="nav-link" style="color: white;" >Cart</a></li>
            <?php
            if(isset($_SESSION['any'])) 
            {
            ?>
              <li class="nav-item"><a href="notification.php" class="nav-link" style="color: white;" >Notification</a></li>
              <li class="nav-item"><a href="logout.php" class="nav-link" style="color: white;" >Logout</a></li>
            <?php
            } 
            else 
            {
            ?>
              <li class="nav-item"><a href="signup.php" class="nav-link" style="color: white;" >SignUp</a></li>
              <li class="nav-item"><a href="login.php" class="nav-link" style="color: white;" >Login</a></li>
            <?php
            }
            ?>
          </ul>
        </div>
      </div>
    </nav>

  

    <script>
      document.addEventListener("DOMContentLoaded", function() {
          document.getElementById("customize-room-btn").addEventListener("click", function() {
              window.location.href = "customize-room.html"; // Change this to your customization page URL
          });
      });
    </script>

    <script src="https://cdn.botpress.cloud/webchat/v2.2/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2025/02/11/14/20250211140423-EEKWUW8L.js"></script>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
          document.getElementById('chatbot-btn').addEventListener('click', function() {
              document.getElementById('chatbot-container').style.display = 'flex';
          });

          document.getElementById('close-chatbot').addEventListener('click', function() {
              document.getElementById('chatbot-container').style.display = 'none';
          });
      });
    </script>
  </body>
</html>
