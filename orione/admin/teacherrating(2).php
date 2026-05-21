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




<div class="col-lg-6">

<div class="card">
  <div class="card-body">
    <h5 class="card-title">Teacher Rating Form</h5>

    <!-- Vertical Form -->
    <form class="row g-3">
      <div class="col-12">
        <label for="inputNanme4" class="form-label">1.Teaching Style</label>
        <select class="form-select" name="gender">
                  <option selected disabled>Rate</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                </select>
      </div>
      <div class="col-12">
        <label for="inputEmail4" class="form-label">2.Clarity</label>
        <select class="form-select" name="gender">
                  <option selected disabled>Rate</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                </select>
      </div>
      <div class="col-12">
        <label for="inputPassword4" class="form-label">3.Communication</label>
        <select class="form-select" name="gender">
                  <option selected disabled>Rate</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                </select>
      </div>
      <div class="col-12">
        <label for="inputAddress" class="form-label">4.Behaviour</label>
        <select class="form-select" name="gender">
                  <option selected disabled>Rate</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                </select>
      </div>
      <div class="col-12">
        <label for="inputAddress" class="form-label">5.Punctuality</label>
        <select class="form-select" name="gender">
                  <option selected disabled>Rate</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                </select>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form><!-- Vertical Form -->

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