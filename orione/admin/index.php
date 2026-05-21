<?php
require 'header.php';
$email = $_SESSION['email'];

//count of total members
$sql1 = "SELECT *
       FROM student
       JOIN login ON student.email = login.email
       WHERE login.status = '1'";
      //  echo $sql;

$data1 = select_data($sql1);
$count1 = mysqli_num_rows($data1);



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



//count of total members
$sql2 = "SELECT *
       FROM teacher
       JOIN login ON teacher.email = login.email
       WHERE login.status = '1'";

$data2 = select_data($sql2);
$count2 = mysqli_num_rows($data2);



//count of pending users
$sql3 = "SELECT * FROM login where status='0' and usertype='2'";
$data3 = select_data($sql3);
$count3 = mysqli_num_rows($data3);

//count of suspended users
$sql7 = "SELECT * FROM login where status='-1' and usertype='2'";
$data7 = select_data($sql7);
$count7 = mysqli_num_rows($data7);

//count of rejected users
$sql8 = "SELECT * FROM login where status='-2' and usertype='2'";
$data8 = select_data($sql8);
$count8 = mysqli_num_rows($data8);




//count of total members
$sql10 = "SELECT *
       FROM alumni
       JOIN login ON alumni.email = login.email
       WHERE login.status = '1'";
      //  echo $sql;

$data10 = select_data($sql10);
$count9 = mysqli_num_rows($data10);



//count of pending users
$sql11 = "SELECT * FROM login where status='0' and usertype='3'";
$data11 = select_data($sql11);
$count10 = mysqli_num_rows($data11);

//count of suspended users
$sql12 = "SELECT * FROM login where status='-1' and usertype='3'";
$data12 = select_data($sql12);
$count11 = mysqli_num_rows($data12);

//count of rejected users
$sql13 = "SELECT * FROM login where status='-2' and usertype='3'";
$data13 = select_data($sql13);
$count12 = mysqli_num_rows($data13);




?>





<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
  <!-- Website Traffic -->

  <div class="row">
    <div class="col-lg-4">

      <div class="card">

        <div class="card-body pb-0">

          <div class="row">
            <div class="col-md-11">
              <h5 class="card-title">Students</h5>
            </div>
            <div class="col-md-1 pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">


                  <li><a class="dropdown-item" href="pending.php">Pending Students</a></li>
                  <li><a class="dropdown-item" href="suspended.php">Suspended Students</a></li>
                  <li><a class="dropdown-item" href="rejected.php">Rejected Students</a></li>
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
                      value: <?php echo $count4 ?>,
                      name: 'Pending Students'
                    },
                    {
                      value: <?php echo $count1 ?>,
                      name: 'Active Students'
                    },
                    {
                      value: <?php echo $count5 ?>,
                      name: 'Rejected Students'
                    },
                    {
                      value: <?php echo $count6 ?>,
                      name: 'Suspended Students'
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
              <h5 class="card-title">Teachers</h5>
            </div>
            <div class="col-md-1 pt-3">
              <div class="filter">
                <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                  <li class="dropdown-header text-start">
                    <h6>Filter</h6>
                  </li>

                  <li><a class="dropdown-item" href="pending(T).php">Pending Teachers</a></li>
                  <li><a class="dropdown-item" href="suspended(T).php">Suspended Teachers</a></li>
                  <li><a class="dropdown-item" href="rejected(T).php">Rejected Teachers</a></li>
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
                      name: 'Pending Teachers'
                    },
                    {
                      value: <?php echo $count2 ?>,
                      name: 'Active Teachers'
                    },
                    {
                      value: <?php echo $count7 ?>,
                      name: 'Rejected Teachers'
                    },
                    {
                      value: <?php echo $count8 ?>,
                      name: 'Suspended Teachers'
                    }
                  ]
                }]
              });
            });
          </script>

        </div>
      </div>
      
      <!-- End Website Traffic2 -->
    </div><div class="col-lg-4">

<div class="card">

  <div class="card-body pb-0">

    <div class="row">
      <div class="col-md-11">
        <h5 class="card-title">Alumnies</h5>
      </div>
      <div class="col-md-1 pt-3">
        <div class="filter">
          <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">


            <li><a class="dropdown-item" href="pending.php">Pending Alumnies</a></li>
            <li><a class="dropdown-item" href="suspended.php">Suspended Alumnies</a></li>
            <li><a class="dropdown-item" href="rejected.php">Rejected Alumnies</a></li>
          </ul>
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
                value: <?php echo $count9 ?>,
                name: 'Pending Alumnies'
              },
              {
                value: <?php echo $count10 ?>,
                name: 'Active Alumnies'
              },
              {
                value: <?php echo $count11 ?>,
                name: 'Rejected Alumnies'
              },
              {
                value: <?php echo $count12 ?>,
                name: 'Suspended Alumnies'
              }
            ]
          }]
        });
      });
    </script>

  </div>
</div>

  </div>
  <script>
    let count = [];
    let artform = [];
  </script>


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
     count.push('<?php echo  $count12; ?>');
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