<?php
$con=mysqli_connect("localhost","root","","eyecare")or die("Database Error....!");

                  $res=mysqli_query($con,"SELECT * FROM hospital1 WHERE h_city='".$_POST['cid']."'");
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