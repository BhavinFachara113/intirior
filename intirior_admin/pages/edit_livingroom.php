<?php
include("config.php");
?>
<?php
 $msg="";
  if(isset($_POST['add_product']))
  {
    $id = $_GET['btn_edit'];
    $name=$_POST['p_name'];
    $price=$_POST['p_price'];
    $image=$_POST['p_image'];
    $type=$_POST['p_type'];
    $width=$_POST['p_size_width'];
    $height=$_POST['p_size_height'];
    $size=$width." X ".$height;
    $quantity=$_POST['p_quantity'];
    $status=$_POST['p_status'];
    $insert="UPDATE product SET Name='$name',Price=$price,Image='$image',Type='$type',Size='$size',Quantity=$quantity,Status=$status where id='$id'";
    $s=$c->query($insert);
    ?>
    <script>
        window.location.href = "livingroom.php";
      </script>
    <?php
  }
?>

<?php
include_once("left_panal.php");
?>
<html>

<head>
    <style>
        *{
            margin: 0%;
            padding: 0%;
        }
        #new_product{
            width: 75%;
            height: 600px;
            /* border: 1px solid black; */
            margin-left: 20%;
            color: black;
        }
        #new_product_form{
            width: 80%;
            height: 89%;
            /* border: 1px solid black; */
            margin-top: 30px;
            margin-left: 100px;
            background-color:black;
            border-radius: 10px;
            backdrop-filter: blur(20px);
        }
        #new_product_form_msg{
            text-align: center;
            margin-top: 20px;
            font-size: 20px;
            color:white;
            margin-bottom: 30px;
            padding-top: 50px;
        }
    
        #new_product_form_label_image{
            margin-left: 100px;
            margin-top: 15px;
            color:white;
            margin-right: 10px;
            font-size: 14px;
        }
        #new_product_form_image{
            width: 585px; 
            border: 1px solid black;
            border-radius: 5px; 
            font-size: 13px;
            padding: 5px;
        }
        #new_product_form_price{
            width: 250px; 
            border: 1px solid black;
            border-radius: 5px; 
            font-size: 13px;
            padding: 5px; 
        }
        #new_product_form_label_type{
            margin-left: 5px;
            margin-top: 15px;
            color:white;
            margin-right: 10px;
            font-size: 14px;
        }
        #new_product_form_type{
            width: 260px; 
            border: 1px solid black;
            border-radius: 5px; 
            margin-left: 15px;
            font-size: 13px;
            padding: 5px; 
        }
        #new_product_form_size_width{
            width: 250px; 
            border: 1px solid black;
            border-radius: 5px;
            margin-right: 65px;  
            font-size: 13px;
            padding: 5px; 
        }
        #new_product_form_size_height{
            width: 255px; 
            border: 1px solid black;  
            border-radius: 5px;  
            font-size: 13px;
            padding: 5px;  
        }
        #new_product_form_quantity{
            width: 253px; 
            border: 1px solid black;  
            border-radius: 5px;  
            font-size: 13px;
            padding: 5px;  
        }
        #new_product_form_add_product{
            margin-left: 400px;
            border: 1px solid black;
            border-radius: 5px;
            padding-left: 5px;
            padding-right: 5px;
            color: white;
            background-color:rgba(255, 255, 255, 0.221);
            backdrop-filter: blur(25px);
            margin-top: 30px;
        }
        #new_product_form_back{
            margin-left: 20px;
            width: 100px;
            height: 30px;
            display:flex;
            margin-top: 80px;
            /* border: 1px solid black; */
        }
        #new_product_form_back_img{
            width: 20px;
            height: 20px;
            display: inline;
        }
        #new_product_form_back_msg{
            color: white;
            margin-left: 5px;
            margin-top: 5px;
            display: inline;
        }
    </style>
</head>
<link rel="stylesheet" href="./css/add_ready_to_cook.css">
<!--     Fonts and icons     -->
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
<!-- Nucleo Icons -->
<link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
<link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
<!-- Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- CSS Files -->
<link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.1.0" rel="stylesheet" />
<!-- Nepcha Analytics (nepcha.com) -->
<!-- Nepcha is a easy-to-use web analytics. No cookies and fully compliant with GDPR, CCPA and PECR. -->
<script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
<link href="./css/add_ready_to_cook.css" rel="stylesheet">

<body>
<main class="main-content position-relative border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-white active" aria-current="page">Bathtub</li>
          </ol>
          <h6 class="font-weight-bolder text-white mb-0">Bathtub</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group">
              <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
              <input type="text" class="form-control" placeholder="Type here...">
            </div>
          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white font-weight-bold px-0">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign In</span>
              </a>
            </li>
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                </div>
              </a>
            </li>
            <li class="nav-item px-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0">
                <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
              </a>
            </li>
            <li class="nav-item dropdown pe-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-bell cursor-pointer"></i>
              </a>
              <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="../assets/img/team-2.jpg" class="avatar avatar-sm  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New message</span> from Laur
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          13 minutes ago
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="../assets/img/small-logos/logo-spotify.svg" class="avatar avatar-sm bg-gradient-dark  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New album</span> by Travis Scott
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          1 day
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="avatar avatar-sm bg-gradient-secondary  me-3  my-auto">
                        <svg width="12px" height="12px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>credit-card</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(453.000000, 454.000000)">
                                  <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                  <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          Payment successfully completed
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          2 days
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->

    <?php
       $id = $_GET['btn_edit'];
       $select="SELECT * FROM product where id=$id";
       $data=$c->query($select);
       $row=$data->fetch_assoc();
    ?>
    <div id="new_product">
        <form id="new_product_form" action="" method="post">
            <p id="new_product_form_msg">ADD NEW PRODUCT</p>
            <label id="new_product_form_label_image" for="">Name:</label>
            <input id="new_product_form_image" style="margin-left: 23px;" type="text" name="p_name" value="<?php echo $row['Name']; ?>"required><br>

            <label for="" id="new_product_form_label_image">Image:</label>
            <input id="new_product_form_image" style="margin-left: 19px;"  type="text" name="p_image" value="<?php echo $row['Image'];?>" required><br>

            <label id="new_product_form_label_image" for="">Price:</label>
            <input id="new_product_form_price" style="margin-left: 28px;"  type="number" name="p_price" value="<?php echo $row['Price'];?>" required>

            <label id="new_product_form_label_type" for="new_product_form_type">Type:</label>
            <select id="new_product_form_type" name="p_type" required>
            <option value="" disabled selected>Select a product type</option>
            <option value="Bathroom" <?php if($row['Type'] == 'Bathroom') echo 'selected'; ?>>Bathroom</option>
            <option value="Livingroom"<?php if($row['Type'] == 'Livingroom') echo 'selected'; ?>>Livingroom</option>
            <option value="Badroom"<?php if($row['Type'] == 'Badroom') echo 'selected'; ?>>Badroom</option>
            <option value="kitchen"<?php if($row['Type'] == 'kitchen') echo 'selected'; ?>>kitchen</option>
            <option value="wardrob"<?php if($row['Type'] == 'wardrob') echo 'selected'; ?>>wardrob</option>
            </select><br>


            <label id="new_product_form_label_image" for="">Size:</label>
            <input id="new_product_form_size_width" style="margin-left: 33px;" type="text"  name="p_size_width" value="<?php echo explode(' X ', $row['Size'])[0]; ?>"  required>
            <input id="new_product_form_size_height" style="margin-left: 10px;" type="text" name="p_size_height" value="<?php echo explode(' X ', $row['Size'])[1]; ?>"  required><br>

            <label id="new_product_form_label_image" style="margin-right: 3px;" for="">Quantity:</label>
            <input id="new_product_form_quantity" style="margin-left: 6px;" type="number" value="<?php echo $row['Quantity'];?>" name="p_quantity" required>

            <label for="" id="new_product_form_label_image" style="margin-left: 5px;">Status:</label>
            <input id="new_product_form_quantity" style="margin-left:5px;" type="number" value="<?php echo $row['Status'];?>" name="p_status" min="0" max="1" required><br>

            <input type="submit" id="new_product_form_add_product" name="add_product" value="Add Product"><br>
            <div id="new_product_form_back"><a id="new_product_form_back_msg" href="./livingroom.php"><img id="new_product_form_back_img" src="./img/back.jpg" alt=""> Back</a></div>
        </form>
    </div>
    <?php
    include("setting.php");
    ?>
</body>

</html>

<?php

?>