 
 <?php
 require 'header.php';
 
 $email=$_SESSION['email'];
 ?>
 
 <head>
    <title>Teacher Rating Form</title>
    <style>
        .star {
            font-size: 20px;
            color: gold;
            cursor: pointer;
        }

        .rating input[type="radio"] {
            display: none;
        }

        .rating input[type="radio"] + .star::before {
            content: "\2606"; /* Empty star (outline) */
        }

        .rating input[type="radio"]:checked + .star::before {
            content: "\2605"; /* Filled star (color) */
            color: orange;
        }

</style>


</head>

   <main id="main" class="main">
 
     <div class="pagetitle">
       <h1>Dashboard</h1>
       <nav>
         <ol class="breadcrumb">
           <li class="breadcrumb-item"><a href="../index.html">Home</a></li>
           <li class="breadcrumb-item active">Student</li>
         </ol>
       </nav>
     </div><!-- End Page Title -->
 
     <section class="section dashboard">
       <div class="row">
 
       <section class="section">
       <div class="row">
         <div class="col-lg-12">
         <center>
 <div class="card">
            <div class="card-body">
              <h5 class="card-title">Teacher Rating Form</h5>

              <!-- Vertical Form -->
              <form class="row g-3">
                <div class="col-12">
                   <label for="inputNanme4" class="form-label">1.Teaching Style</label>

                    <div class="rating">
                     <input type="radio" name="rating1" value="1" id="rating1-1">
                     <label class="star" for="rating1-1"></label>

                    <input type="radio" name="rating1" value="2" id="rating1-2">
                    <label class="star" for="rating1-2"></label>

                    <input type="radio" name="rating1" value="3" id="rating1-3">
                    <label class="star" for="rating1-3"></label>

                    <input type="radio" name="rating1" value="4" id="rating1-4">
                    <label class="star" for="rating1-4"></label>

                    <input type="radio" name="rating1" value="5" id="rating1-5">
                    <label class="star" for="rating1-5"></label>
                    </div>
                  
                </div>

                <div class="col-12">
                  <label for="inputEmail4" class="form-label">2.Clarity</label>
                  <div class="rating">
                  <input type="radio" name="rating2" value="1" id="rating2-1">
                  <label class="star" for="rating2-1"></label>

                  <input type="radio" name="rating2" value="2" id="rating2-2">
                  <label class="star" for="rating2-2"></label>

                  <input type="radio" name="rating2" value="3" id="rating2-3">
                  <label class= "star" for="rating2-3"></label>

                  <input type="radio" name="rating2" value="4" id="rating2-4">
                  <label class="star" for="rating2-4"></label>

            <input type="radio" name="rating2" value="5" id="rating2-5">
            <label class="star" for="rating2-5"></label>
        </div>
        </div>


                <div class="col-12">

                <label for="inputPassword4" class="form-label">3.Communication</label>
                <div class="rating">
                <input type="radio" name="rating3" value="1" id="rating1">
                <label class="star" for="rating1"></label>

                <input type="radio" name="rating3" value="2" id="rating2">
                <label class="star" for="rating2"></label>

                <input type="radio" name="rating3" value="3" id="rating3">
                 <label class="star" for="rating3"></label>

                <input type="radio" name="rating3" value="4" id="rating4">
                <label class="star" for="rating4"></label>

                <input type="radio" name="rating3" value="5" id="rating5">
                <label class="star" for="rating5"></label>
              </div>
              </div>
              
                <div class="col-12">
                  <label for="inputAddress" class="form-label">4.Behaviour</label>
                  <div class="rating">
                  <input type="radio" name="rating4" value="1" id="rating1">
            <label class="star" for="rating1"></label>

            <input type="radio" name="rating4" value="2" id="rating2">
            <label class="star" for="rating2"></label>

            <input type="radio" name="rating4" value="3" id="rating3">
            <label class="star" for="rating3"></label>

            <input type="radio" name="rating4" value="4" id="rating4">
            <label class="star" for="rating4"></label>

            <input type="radio" name="rating4" value="5" id="rating5">
            <label class="star" for="rating5"></label>
                  </div>

                  <div class="col-12">
                  <label for="inputAddress" class="form-label">5.Punctuality</label>
                  <input type="radio" name="rating3" value="1" id="rating1">
            <label class="star" for="rating1"></label>

            <input type="radio" name="rating5" value="2" id="rating2">
            <label class="star" for="rating2"></label>

            <input type="radio" name="rating5" value="3" id="rating3">
            <label class="star" for="rating3"></label>

            <input type="radio" name="rating5" value="4" id="rating4">
            <label class="star" for="rating4"></label>

            <input type="radio" name="rating5" value="5" id="rating5">
            <label class="star" for="rating5"></label>
                  </div>
                <div></div>
                <div></div>
                <div></div>


        

        <div class="col-12">
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- Vertical Form -->

</center>

            </div>
          </div>


        </main><!-- End #main -->


        <?php 
  
        echo "user :";
        echo $email;
  
        ?>
  
  
  
  
        </div>
      </section>
  
    </main><!-- End #main -->
  
   
  <?php 
  
  
  require 'footer.html';
  
  ?>