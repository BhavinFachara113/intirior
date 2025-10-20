<?php
include_once("header.php");
if(isset($_SESSION['any']))
{
   $user=$_SESSION['any'];
}
else
{
 echo '<p style="color: red; font-weight: bold;">You need to log in first!</p>';
 header("Location: login.php?message=need_login");
 exit();
}

if(isset($_GET["btn_delete"]))
{
  $id=$_GET['btn_delete'];
  $delete="DELETE FROM orders where Id='$id';";
  $s=$c->query($delete);
}

?>

<html>
<head>
<link rel="stylesheet" href="./css/notification.css">
</head>
<body style="background-color: black;">
    <div style="margin-top: 100px;">

    </div>
        <div id="main">
         <div id="display">
          <table id="display_table">
            <tr id="display_table_tr">
                <th id="display_table_tr_td">Name</th>
                <th id="display_table_tr_td">Phone</th>
                <th id="display_table_tr_td">Address</th>
                <th id="display_table_tr_td">Email</th>
                <th id="display_table_tr_td">Payment Method</th>
                <th id="display_table_tr_td">Product</th>
                <th id="display_table_tr_td">Size</th>
                <th id="display_table_tr_td">Quantity</th>
                <th id="display_table_tr_td">Total Item</th>
                <th id="display_table_tr_td">Total</th>
                <th id="display_table_tr_td">Opation</th>
            </tr>
           <?php
              $select="select * from orders where Email='$user'";
              $data=$c->query($select);
              while($row=$data->fetch_assoc())
              {
                ?>
                <tr id="display_table_tr">
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Name'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Phone'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Address'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Email'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Payment_Method'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Product_Name'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Product_Size'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Product_Quantity'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Total_Item'] ?></td>
                  <td id="display_table_tr_td" style="color: gray;"><?php echo$row['Total'] ?></td>
                  <td id="display_table_tr_td">
                      <a href="./notification.php?btn_delete=<?php echo $row['Id']; ?>"><div >Cancel</div></a> 
                      </a>
                  </td>
                </tr>

               <?php
              }
           ?>
          </table>
         </div>
        </div>        
</body> 
</html>

<?php
include_once("footer.php");
?>
