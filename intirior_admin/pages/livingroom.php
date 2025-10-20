<?php
include("config.php");
session_start();
error_reporting(0);
?>
<?php
  if(isset($_GET["btn_delete"]))
  {
    $id=$_GET['btn_delete'];
    $delete="DELETE FROM product where Id='$id';";
    $s=$c->query($delete);
  }
?>

<?php
  if(isset($_GET['btn_approved']))
  {
    $id=$_GET['btn_approved'];
    $s=1;
    $approved="UPDATE product SET Status='$s' where Id='$id';";
    $a=$c->query($approved);
  }
?>

<?php
  if(isset($_GET['btn_reject']))
  {
    $id=$_GET['btn_reject'];
    $s=0;
    $reject="UPDATE product SET Status='$s' where Id='$id';";
    $a=$c->query($reject);
  }
?>
<?php
include_once("left_panal.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .display_product{
            background-color:black;
            width: 80%;
            height: 600px;
            border: 1px solid black;
            margin-left: 19%;
            border-radius: 10px;
        }
        *{
            margin: 0%;
            padding: 0%;
        }
        #product_add_new_data{
            border:1px solid black;
            width: 120px;
            height: 30px;
            margin-left: 88%;
            margin-top: 10px;
            border-radius: 5px;
            color: black;
            display: flex;
            background-color:rgba(255, 255, 255, 0.221);
            backdrop-filter: blur(20px);
        }
        #product_add_new_data_msg{
            text-decoration: none;
            display: inline;
            color: white;
        }
        #product_add_new_data_img{
            width: 20px;
            height: 20px;
            display: inline;
            margin-right: 10px;
            margin-left: 5px;
        }
        #product_data_display_table{
            /* border: 1px solid black; */
            width: 96%;
            height: auto;
            margin-bottom: 50px;
            margin-left: 25px;
            margin-top: 10px;
            background-color:rgba(255, 255, 255, 0.221);
            backdrop-filter: blur(20px);
            color: white;
        }
        #product_data_display_table_th{
            border: 1px solid black;
            width: 20px;
            text-align: center;
            color: white;
        }
        #product_data_display_td{
            border: 1px solid black;
            /* width: 30px; */
            text-align: center;
            color: #b1b9c4;
        }
        #product_data_display_td_name{
            border: 1px solid black;
            width: 80px;
            text-align: center;
            color: #b1b9c4;
        }
        #product_data_display_td_option_updata{
            width: 30px;
            height: 30px;
            margin-right: 5px;
        }
        #product_data_display_td_option_delete{
            width: 30px;
            height: 30px;
            margin-right: 5px;
        }
        #product_data_display_td_option_appoved{
            width: 30px;
            height: 30px;
            margin-right: 5px;
        }
        #product_data_display_td_option_reject{
            width: 30px;
            height: 30px;
            margin-right: 5px; 
        }
        #product_data_display_td_button{
            width: 100px;
            height: 30px;
            background-color: #e4387796;
            border: 1px solid black;
            border-radius: 5px;
        }
    </style>
</head>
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

   <div class="display_product">
     <div id="product_add_new_data"> <a href="./add_livingroom.php" id="product_add_new_data_msg"><img id="product_add_new_data_img" src="./img/add.jpg" alt="">ADD NEW</a></div>
      <table id="product_data_display_table">
       <tr>
           <th id="product_data_display_table_th">Name</th>
           <th id="product_data_display_table_th">Price</th>
           <th id="product_data_display_table_th">Image</th>
           <th id="product_data_display_table_th">Type</th>
           <th id="product_data_display_table_th">Size</th>
           <th id="product_data_display_table_th">Quantity</th>
           <th id="product_data_display_table_th">Status</th>
           <th id="product_data_display_table_th">Option</th>
       </tr>
       <?php
         $select="select * from product where Type='Livingroom'";
         $data=$c->query($select);
         while($row=$data->fetch_assoc())
         {
            ?>
           <tr>
               <td id="product_data_display_td_name"><?php echo $row['Name'];?></td>
               <td id="product_data_display_td"><?php echo $row['Price'];?></td>
               <td id="product_data_display_td"><?php echo $row['Image'];?></td>
               <td id="product_data_display_td"><?php echo $row['Type'];?></td>
               <td id="product_data_display_td"><?php echo $row['Size'];?></td>
               <td id="product_data_display_td"><?php echo $row['Quantity'];?></td>
               <td id="product_data_display_td"><?php echo $row['Status'];?></td>
               <td id="product_data_display_td"><a href="edit_livingroom.php?btn_edit=<?php echo $row['id'];?>"><img id="product_data_display_td_option_updata" src="./img/updata1.jpg" alt=""></a><a href="livingroom.php?btn_delete=<?php echo $row['id'];?>"><img id="product_data_display_td_option_delete" src="./img/delete.jpg" alt=""></a><a href="livingroom.php?btn_approved=<?php echo $row['id'];?>"><img id="product_data_display_td_option_appoved" src="./img/appoved.jpg" alt=""></a><a href="livingroom.php?btn_reject=<?php echo $row['id'];?>"><img id="product_data_display_td_option_reject" src="./img/reject.jpg" alt=""></a></td>
           </tr>
           <?php
         }
        ?>       
      </table>
   </div>
</body>
</html>
  <?php
include_once("setting.php");
?>