<?php
require 'header.php';

$email = $_SESSION['email'];

?>
<main id="main" class="main">

	<div class="pagetitle">
		
		<nav>
			<ol class="breadcrumb">
				
				<li class="breadcrumb-item active">Student</li>
				<li class="breadcrumb-item active">Classroom</li>
			</ol>
		</nav>
		<h1>Class Rooms</h1>
	</div><!-- End Page Title -->


	<section>
		<div class="row">
			<div class="col-md-6">


				<?php

				$sql = "SELECT * FROM classroom cs, academic a, student s,course c , teacher t where s.course=a.course and s.semester=a.semester and a.th_email=cs.th_email and s.email='$email' and s.course=c.course_id and t.email=cs.th_email";
				// echo $sql;
				$data = select_data($sql);

				while ($row = mysqli_fetch_array($data)) {

					?>


					<!-- Card with titles, buttons, and links -->
					<div class="card">
						<a href="viewclassrooms.php?cid=<?php echo $row['cid']; ?>">
							<div class="card-body pb-0">
								<h5 class="card-title">
									<?php echo $row['subject']; ?>
								</h5>
								<h6 class="card-subtitle mb-2 text-muted"> S<?php echo $row['semester']; ?>
									<?php echo $row['course']; ?>
								</h6>
								<p  style="color:green"; class="card-text"><i class="bi bi-person-fill"></i> <b><?php echo $row['full_name']; ?><b></p>
								

							</div>
						</a>

					</div>

					<?php
				}
				?>


			</div>
			<div class="col-md-4">

			</div>
		</div>


	</section>



</main><!-- End #main -->


<?php

echo "Sudent :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>