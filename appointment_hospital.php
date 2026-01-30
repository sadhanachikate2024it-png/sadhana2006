<!DOCTYPE html>
<html lang="en">
<?php
$con=mysqli_connect("localhost","root","","eyecare")or die("Database Error....!");
$hdata=mysqli_fetch_row(mysqli_query($con,"SELECT * FROM hospital1 WHERE ID='".$_GET['id']."'"));
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Online EyeCare Service</title>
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

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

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
        <i class="bi bi-phone"></i> Call us now +1 5589 55488 55
      </div>
    </div>
  </div>

  <!-- ======= Header ======= -->
 <?php
 include('menu.php');
 ?>
  <!-- ======= Hero Section ======= -->
  
  <main id="main">

    
<br>
<br>
<br>
<br>
    <!-- ======= Appointment Section ======= -->
    <section id="appointment" class="appointment section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h4>Make an Appointment at <b style="color: green"><?php echo $hdata[9]?></b></h4>
          <p>Submit below form</p>
        </div>

        <form action="appointment_hospital.php?id=<?php echo $hdata[0]?>" method="POST" method="POST" enctype="multipart/form-data">
          <div class="row">
            <div class="col-md-4 form-group">
              <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" >
              <input type="hidden" name="id" value="<?php echo $_GET['id']?>" class="form-control" id="name" placeholder="Your Name" >
            </div>
            <div class="col-md-4 form-group mt-3 mt-md-0">
              <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" >
            </div>
            <div class="col-md-4 form-group mt-3 mt-md-0">
              <input type="number" class="form-control" name="phone" id="phone" placeholder="Your Phone" >
            </div>
          </div>
          <div class="row">
            <div class="col-md-1">
              <label style="margin-top: 20px">DOB</label>
            </div>
            <div class="col-md-3 form-group mt-3">
              <input type="date" name="date" class="form-control datepicker" id="date" placeholder="Appointment Date" >
            </div>
           
            <div class="col-md-2 form-group mt-3">
              <select name="gender" id="doctor" class="form-select">
                <option value="">Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>

            <div class="col-md-2 form-group mt-3">
              <input type="text" name="age" class="form-control datepicker" id="date" placeholder="Age" >
            </div>
            <div class="col-md-1">
              <label style="margin-top: 20px">Photo</label>
            </div>
             <div class="col-md-3 form-group mt-3">
              <input type="file" name="image" class="form-control datepicker" id="date"  >
            </div>

          </div>

          <div class="row">
            <div class="col-md-6 form-group mt-3">
              <textarea class="form-control" name="address" placeholder="Enter Your Address"></textarea>
              
            </div>
            <div class="col-md-6 form-group mt-3">
              <textarea class="form-control" name="problem" placeholder="Enter Your Problem"></textarea>
            </div>
          </div>
          <br>
          
          <div class="text-center"><button type="submit" class="btn btn-success" name="save">Make an Appointment</button></div>
        </form>

      </div>
    </section><!-- End Appointment Section -->

    

    <!-- ======= Doctors Section ======= -->
    <section id="doctors" class="doctors section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Doctors</h2>
        </div>

        <div class="row">
          <?php
              $res=mysqli_query($con,"SELECT * FROM doctor WHERE HID='".$_GET['id']."'");
                    while($row=mysqli_fetch_row($res))
                    {
          echo'<div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <div class="member" data-aos="fade-up" data-aos-delay="100">
              <div class="member-img">
                <img src="hospital/'.$row[9].'" class="img-fluid" alt="">
                <div class="social">
                  <a href=""><i class="bi bi-twitter"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4>'.$row[1].'</h4>
                <span>'.$row[3].'</span>
              </div>
            </div>
          </div>'

          ;
        }

          ?>

         

        </div>

      </div>
    </section><!-- End Doctors Section -->

   


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
<?php
  include('footer.php');
?>

  <div id="preloader"></div>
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
<?php
  if(isset($_POST['save']))
  {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $date=$_POST['date'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $address=$_POST['address'];
    $problem=$_POST['problem'];
    $id=$_POST['id'];
    
    $max_id=1;
 $max1=mysqli_query($con,"select MAX(ID) from patient_registration");
 $max=mysqli_fetch_row($max1);

      if($max[0])
      {
        $max=$max[0];
        $max_id=$max+1;
      }
      else 
      {
       $max_id=1;
       } 
      $file_exists=array("jpg","jpeg","png","gif","bmp","pdf");//file extenssions supported for upload 
        
        $upload_exists = end (explode('.', $_FILES["image"]["name"]));//find extension of file 
        if(($upload_exists==null )||($upload_exists==""))//file is none or of 0kb
        {
            
            echo"<script>alert('uncompatible file'); 
            </script>";
        }
        else
        {
            if((($_FILES['image']['size']<2000000) || in_array($upload_exists,$file_exists)))//file size & file extension support
            {
             $newname="$max_id"."_patient."."png";//name of file name to be saved
                echo$targetfile='hospital/upload/'.$newname;//location of folder with target file name 
                echo$targetfile2='upload/'.$newname;//location of folder with target file name 
                if($_FILES['image']['error']>0)//check if any error in file 
                {
                    echo"<script>alert('image 2 large  or pdf large size should b less than 2 mb');
                    </script>";
                }
                else
                {
                    //upload file to location set above
                    move_uploaded_file($_FILES['image']['tmp_name'],$targetfile);// 
  
    if(mysqli_query($con,"INSERT INTO patient_registration VALUES('','".$name."','".$email."','".$gender."','".$age."','".$problem."','".$phone."','".$address."','".$id."','','','','no','".$targetfile2."')"))

    {
      echo "<script>
      alert('Appointment Detail Sent You Will Get Confirmation soon...!');
      window.location.href='index.php';
      </script>";
    }
    else
    {
      echo "<script>
      alert('patient not added');
      window.location.href='index.php';
      </script>";
    }
  }
}
}
}
?>
