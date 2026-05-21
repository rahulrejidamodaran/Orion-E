<?php
require 'header.php';
$email = $_SESSION['email'];

$sql1 = "SELECT * FROM book b where b.email='$email' ";
 //echo $sql1;

$data1 = select_data($sql1);
$count1 = mysqli_num_rows($data1);

$sql98="SELECT * FROM book b,booking bk where b.email='$email' and b.id=bk.bookid and bk.status=1";
//echo $sql98;

$data98 = select_data($sql98);
$count98 = mysqli_num_rows($data98);

$sql99="SELECT * FROM book where email='$email' and status='2'";
echo $sql99;

$data99 = select_data($sql99);
$count99 = mysqli_num_rows($data99);

/*
//count of pending users
$sql4 = "SELECT * FROM login where status='0' and usertype='1'";
$data4 = select_data($sql4);
$count4 = mysqli_num_rows($data4);

//count of suspended users
$sql5 = "SELECT * FROM login where status='-1' and usertype='1'";
$data5 = select_data($sql5);
$count5 = mysqli_num_rows($data5);

//count of rejected users
$sql6 = "SELECT * FROM login where status='-2' and usertype='1'";
$data6 = select_data($sql6);
$count6 = mysqli_num_rows($data6);
*/



//count of total members
$sql2 = "SELECT *
       FROM event";

//  echo $sql2;

$data2 = select_data($sql2);
$count2 = mysqli_num_rows($data2);


date_default_timezone_set('Asia/Kolkata'); // Set your desired timezone here
$time = date("H");

date_default_timezone_set('Asia/Kolkata');
$date = date("Y-m-d");


//count of upcoming events

$sql3 = "SELECT * FROM `event` where date >'$date'";

$data3 = select_data($sql3);
$count3 = mysqli_num_rows($data3);

//count of active events
$sql7 = "SELECT * FROM `event` WHERE date ='$date' and $time BETWEEN stime AND etime-1";
$data7 = select_data($sql7);
$count7 = mysqli_num_rows($data7);

//count of completed event
$sql8 = "SELECT * FROM `event` WHERE date < '$date'";
$data8 = select_data($sql8);
$count8 = mysqli_num_rows($data8);





//count of total Complaints

$sql10 = "SELECT *
       FROM complaint where email='$email'";


//  echo $sql;

$data10 = select_data($sql10);
$count9 = mysqli_num_rows($data10);



//count of pending complaints
$sql11 = "SELECT * FROM `complaint` WHERE email= '$email' and reply='0'";
$data11 = select_data($sql11);
$count10 = mysqli_num_rows($data11);

//count of resolved complaints
$sql12 = "SELECT * FROM `complaint` WHERE email= '$email' and reply!='0'";

$data12 = select_data($sql12);
$count11 = mysqli_num_rows($data12);







?>





<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Student</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div>
  <div class="row">

    <div class="col-lg-4">

      <div class="card">


        <div class="card-body pb-0">
          <div class="row">
            <div class="col-md-11">
              <h5 class="card-title">My Events</h5>
            </div>
            <div class="col-md-1 pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

                  <li><a class="dropdown-item" href="upcomingevent.php">Upcoming Events</a></li>
                  <li><a class="dropdown-item" href="activeevent.php">Active Events</a></li>
                  <li><a class="dropdown-item" href="completedevents">Completed Events</a></li>
                </ul>
              </div>
            </div>
          </div>



          <div id="trafficChartArtists" style="min-height: 400px;" class="echart"></div>

          <script>
            document.addEventListener("DOMContentLoaded", () => {
              echarts.init(document.querySelector("#trafficChartArtists")).setOption({
                tooltip: {
                  trigger: 'item'
                },
                legend: {
                  top: '0%',
                  left: 'center'
                },
                series: [{
                  name: '',
                  type: 'pie',
                  radius: ['40%', '70%'],
                  avoidLabelOverlap: false,
                  label: {
                    show: false,
                    position: 'center'
                  },
                  emphasis: {
                    label: {
                      show: true,
                      fontSize: '18',
                      fontWeight: 'bold'
                    }
                  },
                  labelLine: {
                    show: false
                  },
                  data: [{
                    value: <?php echo $count3 ?>,
                    name: 'Upcoming Events'
                  },
                  {
                    value: <?php echo $count7 ?>,
                    name: 'Active Events'
                  },
                  {
                    value: <?php echo $count8 ?>,
                    name: 'Completed Events'
                  }

                  ]
                }]
              });
            });
          </script>

        </div>
      </div>





      <!-- Website Traffic -->
    </div>


    <div class="col-lg-4">

      <div class="card">

        <div class="card-body pb-0">

          <div class="row">
            <div class="col-md-11">
              <h5 class="card-title">Class Rooms</h5>
            </div>
            <div class="col-md-1 pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

                  <li><a class="dropdown-item" href="classroom.php">My Class Rooms</a></li>
                </ul>
              </div>

            </div>
          </div>


          <div id="trafficChartCustomers" style="min-height: 400px;" class="echart"></div>

          <script>
            document.addEventListener("DOMContentLoaded", () => {
              echarts.init(document.querySelector("#trafficChartCustomers")).setOption({
                tooltip: {
                  trigger: 'item'
                },
                legend: {
                  top: '0%',
                  left: 'center',
                },
                series: [{
                  name: '',
                  type: 'pie',
                  radius: ['40%', '70%'],
                  avoidLabelOverlap: false,
                  label: {
                    show: false,
                    position: 'center'
                  },
                  emphasis: {
                    label: {
                      show: true,
                      fontSize: '18',
                      fontWeight: 'bold'
                    }
                  },
                  labelLine: {
                    show: false
                  },
                  data: [{
                    value: <?php echo $count1 ?>,
                    name: 'MY Books'
                  },
                  {
                    value: <?php echo $count98 ?>,
                    name: 'My Bookings'
                  },
                  {
                    value: <?php echo $count99 ?>,
                    name: 'Booking Accepted'
                  }


                  ]
                }]
              });
            });
          </script>

        </div>
      </div>



      <!-- End Website Traffic -->
    </div>



    <div class="col-lg-4">

      <div class="card">

        <div class="card-body pb-0">

          <div class="row">
            <div class="col-md-11">
              <h5 class="card-title">Complaints</h5>
            </div>
            <div class="col-md-1 pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">


                  <li><a class="dropdown-item" href="viewcomplaints.php">Pending Complaints</a></li>
                  <li><a class="dropdown-item" href="resolvedcomplaints.php">Resolved Complaints</a></li>

                </ul>
              </div>
            </div>
          </div>
        </div>


        <div id="trafficChartCustomers1" style="min-height: 400px;" class="echart"></div>

        <script>
          document.addEventListener("DOMContentLoaded", () => {
            echarts.init(document.querySelector("#trafficChartCustomers1")).setOption({
              tooltip: {
                trigger: 'item'
              },
              legend: {
                top: '0%',
                left: 'center',
              },
              series: [{
                name: '',
                type: 'pie',
                radius: ['40%', '70%'],
                avoidLabelOverlap: false,
                label: {
                  show: false,
                  position: 'center'
                },
                emphasis: {
                  label: {
                    show: true,
                    fontSize: '18',
                    fontWeight: 'bold'
                  }
                },
                labelLine: {
                  show: false
                },
                data: [{
                  value: <?php echo $count10 ?>,
                  name: 'Pending Complaints'
                },
                {
                  value: <?php echo $count11 ?>,
                  name: 'Resolved Complaints'
                }

                ]
              }]
            });
          });
        </script>

      </div>
    </div>





    <!-- Website Traffic2 -->

    <?php
    /*
      $sql10 = "SELECT * from add_item ";

      $data10 = select_data($sql10);
      while ($row11 = mysqli_fetch_assoc($data10)) {

        $item_id = $row11['item_id'];
        $count11 = mysqli_num_rows($data10);

        $name = $row11['artform'];


        $sql20 = "SELECT * from booking where item_id='$item_id'";
        $data20 = select_data($sql20);
        $count12 = mysqli_num_rows($data20); */


    ?>
    <script>
      count.push('<?php echo $count12; ?>');
      artform.push('<?php echo $name; ?>');
    </script>

    <?php

    // }
    ?>
    <!--<div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Bar Chart</h5>

        <!- Bar Chart ->
        <div id="barChart" style="min-height: 400px;" class="echart"></div>

        <script>
         
          document.addEventListener("DOMContentLoaded", () => {
            echarts.init(document.querySelector("#barChart")).setOption({
              xAxis: {
                type: 'category',
                data: artform
              },
              yAxis: {
                type: 'value'
              },
              series: [{
                data: count,
                type: 'bar'
              }]
            });
          });
        </script>
      </div>
    </div>
  </div>-->
    <!-- End Bar Chart -->





</main>
<!-- End #main -->



<?php

require 'footer.html';

?>