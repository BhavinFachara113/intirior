<?php
include_once("./header.php");
error_reporting(0);
?>

<?php
if (isset($_POST['login'])) {
  $username = $_POST["email"];
  $password = $_POST["password"];
  $mesg="";
  $select = "select * from registration";
  $data = $c->query($select);
  while ($row = $data->fetch_assoc()) {
    if ($row["Email"] == $username) 
    {
      if ($row["Password"] == $password) 
      {
        $_SESSION['any'] = $row['Email'];
        $mesg="";
?>
        <script>
          window.location.href = "index.php";
        </script>
<?php
      } 
      else 
      {
        $mesg = "Invalid User Name Or Password";
      }
    }
  }
}

?>
<section class="home-slider js-fullheight owl-carousel">
  <div class="slider-item js-fullheight" style="background-image:url(images/badroom/img20.jpg);">
    <div class="overlay"></div>
    <div class="container">
      <div class="row slider-text justify-content-center align-items-center">

        <div class="col-md-7 col-sm-12 text-center ftco-animate">
          <h1 class="mb-3 mt-5 bread">Login</h1>
          <p class="breadcrumbs"><span class="mr-2"><a href="index.php">Home</a></span> <span>Contact</span></p>
        </div>

      </div>
    </div>
  </div>
</section>

<section class="ftco-section contact-section">
  <div class="container">
    <div class="row d-flex mb-5 contact-info">
      <div class="col-md-12 mb-4">
        <h2 class="h4">Login</h2>
      </div>
      <div class="w-100"></div>
      <div class="col-md-3">
        <p><span>Address:</span> 198 West 21th Street, Suite 721 New York NY 10016</p>
      </div>
      <div class="col-md-3">
        <p><span>Phone:</span> <a href="tel://1234567920">+ 1235 2355 98</a></p>
      </div>
      <div class="col-md-3">
        <p><span>Email:</span> <a href="mailto:info@yoursite.com">info@yoursite.com</a></p>
      </div>
      <div class="col-md-3">
        <p><span>Website</span> <a href="#">yoursite.com</a></p>
      </div>
    </div>
    <div class="row block-9">
      <div class="col-md-6 order-md-last pr-md-5">
        <form method="post">
         <center><p style="color: red;"><?php echo $mesg; ?></p></center>
          <div class="form-group">
            <input type="text" name="email" class="form-control" placeholder="Enter Your Email">
          </div>
          <div class="form-group">
            <input type="text" name="password" class="form-control" placeholder="Enter Your Password">
          </div>
          <div class="form-group">
            <input type="submit" name="login" value="Login" class="btn btn-primary py-3 px-5">
          </div>
        </form>

      </div>

      <div class="col-md-6">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.4410874096744!2d2.2630352!3d48.8526366!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e6702547c988b1%3A0xb094c582063142a4!2sLichelle%20Silvestry%20Interiors!5e0!3m2!1sen!2sfr!4v1670248123910!5m2!1sen!2sfr"
          width="100%"
          height="450"
          style="border:0;"
          allowfullscreen=""
          loading="lazy">
        </iframe>
      </div>



    </div>
  </div>
</section>

<?php
include_once("footer.php");
?>