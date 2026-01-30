<!DOCTYPE html>
<html lang="en">
<?php
$con=mysqli_connect("localhost","root","","eyecare")or die("Database Error....!");

?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Innovative EyeCare</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
<script type="text/javascript" src="jquery.min.js"></script>
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <script type="text/javascript">
    function get_hospital(hid)
    {
      window.location.href='appointment_hospital.php?id='+hid;
    }
    function get_citywise(cid)
    {
      $.ajax(
            {
              type:"POST",
              url:"show_data_ajax.php",
              data:{cid:cid},
              success:function(data)
              {
                // document.getElementById('Fees').value=data;
                 $("#ct").html(data);

              }
            });
    }
  </script>

  <!-- =======================================================
  * Template Name: Medicio
  * Updated: Jan 09 2024 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/medicio-free-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Top Bar ======= -->
  <div id="topbar" class="d-flex align-items-center fixed-top">
    <div class="container d-flex align-items-center justify-content-center justify-content-md-between">
      <div class="align-items-center d-none d-md-flex">
        <i class="bi bi-clock"></i> Monday - Saturday, 8AM to 10PM
      </div>
      <div class="d-flex align-items-center">
        <i class="bi bi-phone"></i> Call us now  +9189 55488 55
      </div>
    </div>
  </div>

  <!-- ======= Header ======= -->
 <?php
 include('menu.php');
 ?>
  <!-- ======= Hero Section ======= -->
  
  <br>
  <br>
  <br>
  <br>
  <main id="main">

    <!-- ======= Featured Services Section ======= -->
   

   


    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
      <div class="container" data-aos="fade-up">
        <img src="location.gif" style="margin-bottom-left:1200px;height:100px;width:190px;border:200px">
        <br>
        <div class="row">
          <div class="col-lg-3">
            <select class="form-control" style="background-color: pink" onchange="get_citywise(this.value)">
             <option>Select City</option>
              <?php
                    $city1=mysqli_query($con,"SELECT * FROM city");
                    while($city=mysqli_fetch_row($city1))
                    {
                      echo "<option value='".$city[0]."'>$city[1]</option>";
                    }
                    ?>
            </select>
          </div>
        </div>
        <br>
        <div class="row" id="ct">

          <?php
                  $res=mysqli_query($con,"SELECT * FROM hospital1");
                  while($row=mysqli_fetch_row($res))
                  {
                    echo'<div class="col-lg-3" style="padding:20px" onclick="get_hospital('.$row[0].')">
                      <div class="">
                        <i class=""></i>
                        <b style="color:green">'.$row[9].'</b>
                        <p style="color:blue">'.$row[13].'</p>
                        <p style="font-weight:bold">Owner: '.$row[1].'</p>
                        <p>Working From: '.$row[12].'</p>
                        <p>Address: '.$row[7].'</p>
                      </div>
                    </div>
                    <div class="col-lg-3">
                      <img src="admin/'.$row[16].'" class="img img-responsive" style="height: 200px;width: 200px">
                    </div>';
                      }
                    ?>

        </div>



      </div>
    </section><!-- End Features Section -->

   


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
<?php
  include('footer.php');
?>

  <!-- <div id="preloader"></div> -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>