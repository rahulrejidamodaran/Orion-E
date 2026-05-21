<?php

include 'header.php';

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

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">

                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                    <img src="../uploads/profile/<?php echo $user['img'];?>" alt="Profile" class="rounded-circle" style="min-width:250px;">

<div style="margin-left: 450px;margin-top: -40px; z-index: 99;">
    <label class="btn-bs-file btn btn-sm btn-primary">

        <i class="bi bi-camera" id="icon"></i>

    </label>

    <form id="profrm" name="profrm" method="post" style="visibility: hidden;">
        <input type="file" name="propic" id="propic" onchange="return(imgCheck())" />
    </form>
</div>


                        <h2><?php echo $user['full_name'];?></h2>
                        <h3><?php echo $user['department'];?></h3>
                        <div class="social-links mt-2">
                        <a href="https://twitter.com" class="twitter"><i class="bi bi-twitter"></i></a>
                            <a href=" https://www.facebook.com" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href=" https://www.instagram.com" class="instagram"><i class="bi bi-instagram"></i></a>

                           
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-xl-8">

                <div class="card">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#profile-overview">Overview</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                    Profile</button>
                            </li>

                           

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab"
                                    data-bs-target="#profile-change-password">Change Password</button>
                            </li>

                        </ul>
                        <div class="tab-content pt-2">

                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                               <!-- <h5 class="card-title">About</h5>
                                <p class="small fst-italic">Sunt est soluta temporibus accusantium neque nam maiores
                                    cumque temporibus. Tempora libero non est unde veniam est qui dolor. Ut sunt iure
                                    rerum quae quisquam autem eveniet perspiciatis odit. Fuga sequi sed ea saepe at
                                    unde.</p>-->

                                <h5 class="card-title">Profile Details</h5>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Full Name</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['full_name'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Address</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['address'];?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Gender</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['gender'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Dob</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['dob'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Blood-group </div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['blood'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Email </div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['email'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Phone no. </div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['phone'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Qualification </div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['qualification'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Experience-(Year)</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['exp'];?></div>
                                </div>

                            
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Previous Institution</div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['ins'];?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Department </div>
                                    <div class="col-lg-9 col-md-8"><?php echo $user['department'];?></div>
                                </div>
                               

                               

                            </div>

                            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                                <!-- Profile Edit Form -->
                                
                                  <!--  <div class="row mb-3">
                                        <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile
                                            Image</label>
                                        <div class="col-md-8 col-lg-9">
                                            <img src="assets/img/profile-img.jpg" alt="Profile">
                                            <div class="pt-2">
                                                <a href="#" class="btn btn-primary btn-sm"
                                                    title="Upload new profile image"><i class="bi bi-upload"></i></a>
                                                <a href="#" class="btn btn-danger btn-sm"
                                                    title="Remove my profile image"><i class="bi bi-trash"></i></a>
                                            </div>
                                        </div>
                                    </div>-->
                                    <form action="php/updateprofile.php" method="POST">

                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="full_name" type="text" class="form-control" id="fullName"
                                                value="<?php echo $user['full_name'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="address" class="col-md-4 col-lg-3 col-form-label">Address</label>
                                        <div class="col-md-8 col-lg-9">
                                            <textarea name="address" class="form-control" id="about"
                                                style="height: 100px"><?php echo $user['address'];?></textarea>
                                        </div>
                                    </div>

                                   
                                    <div class="row mb-3">
                                        <label for="company" class="col-md-4 col-lg-3 col-form-label">Gender</label>
                                        <div class="col-md-8 col-lg-9">
                                            <select name="gender" id="gender" class="form-select">
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                    </div>




                                    <div class="row mb-3">
                                        <label for="blood" class="col-md-4 col-lg-3 col-form-label">Dob</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="dob" type="date" class="form-control" id="dob"
                                                value="<?php echo $user['dob'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Job" class="col-md-4 col-lg-3 col-form-label">Blood-group</label>
                                        <div class="col-md-8 col-lg-9">
                                        <select name="blood" id="blood" class="form-select">
                                                <option value="A+ve">A+ve</option>
                                                <option value="B+ve">B+ve</option>
                                                <option value="O+ve">O+ve</option>
                                                <option value="AB+ve">AB+ve</option>
                                                <option value="A-Ve">A-Ve</option>
                                                <option value="B-ve">B-ve</option>
                                                <option value="O-ve">O-ve</option>
                                                <option value="AB-ve">AB-ve</option>
                                                <option value="other">other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="email" type="text" class="form-control" id="Country"
                                                value="<?php echo $user['email'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Phone" class="col-md-4 col-lg-3 col-form-label">Phone no.</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="phone" type="text" class="form-control" id="Phone"
                                                value="<?php echo $user['phone'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="subject" class="col-md-4 col-lg-3 col-form-label">Qualification</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="qualification" type="text" class="form-control" id="quali"
                                                value="<?php echo $user['qualification'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="subject" class="col-md-4 col-lg-3 col-form-label">Experience-(Years)</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="experience" type="text" class="form-control" id="exp"
                                                value="<?php echo $user['exp'];?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="subject" class="col-md-4 col-lg-3 col-form-label">Previous Institution</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="ins" type="text" class="form-control" id="ins"
                                                value="<?php echo $user['ins'];?>">
                                        </div>
                                    </div>


                                    <div class="row mb-3">
                                        <label for="department" class="col-md-4 col-lg-3 col-form-label">department</label>
                                        <div class="col-md-8 col-lg-9">
                                        <select name="department" id="department" class="form-select">
                                                <option value="Computer">Computer</option>
                                                <option value="Business">Business</option>
                                                <option value="Commerce">Commerce</option>
                                                <option value="Malayalam">Malayalam</option>
                                                <option value="English">English</option>
                                                
                                            </select>
                                        </div>
                                    </div>
                                   
                                    
                                    

                                  <!--  <div class="row mb-3">
                                        <label for="Twitter" class="col-md-4 col-lg-3 col-form-label">Twitter
                                            Profile</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="twitter" type="text" class="form-control" id="Twitter"
                                                value="https://twitter.com/#">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Facebook" class="col-md-4 col-lg-3 col-form-label">Facebook
                                            Profile</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="facebook" type="text" class="form-control" id="Facebook"
                                                value="https://facebook.com/#">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Instagram" class="col-md-4 col-lg-3 col-form-label">Instagram
                                            Profile</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="instagram" type="text" class="form-control" id="Instagram"
                                                value="https://instagram.com/#">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Linkedin" class="col-md-4 col-lg-3 col-form-label">Linkedin
                                            Profile</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="linkedin" type="text" class="form-control" id="Linkedin"
                                                value="https://linkedin.com/#">
                                        </div>
                                    </div>-->

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success">Save Changes</button>
                                    </div>
                                </form><!-- End Profile Edit Form -->

                            </div>


                            <div class="tab-pane fade pt-3" id="profile-change-password">
                                <!-- Change Password Form -->
                                <form action="php/passchange.php" method="POST">

                                    <div class="row mb-3">
                                        <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="password" type="password" class="form-control"
                                                id="currentPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="newpassword" type="password" class="form-control"placeholder="Minimum 4 characters..."
                                                id="newPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="renewpassword" type="password" class="form-control"
                                                id="renewPassword">
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success">Change Password</button>
                                    </div>
                                </form><!-- End Change Password Form -->

                            </div>

                        </div><!-- End Bordered Tabs -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->
<script>
    // alert("hello");

    
    // Get references to the input and button elements
    const inputElement = document.getElementById("propic");
    const buttonElement = document.getElementById("icon");

    // Add a click event listener to the button
    buttonElement.addEventListener("click", function () {
        // Trigger a click event on the input element
        inputElement.click();
    });

    function imgCheck() {


        alert("hello");

        var form = ['png', 'jpg', 'jpeg'];
        var x = document.getElementById("propic");

        if ('files' in x) {




            var file = x.files[0];
            if ('name' in file && 'size' in file) {
                var name = file.name;
                // alert(name);

                var frm = name.substring(name.indexOf(".") + 1);

                var sizeInMB = (file.size / (1024 * 1024)).toFixed(2);

                // alert(file.height);

                // alert(width);
                if (!form.includes(frm)) {
                    Swal.fire({
                        title: "Upload Failed",
                        text: "Invalid File Format",
                        icon: "error",
                        timer: 1500,
                        showConfirmButton: false,
                        didClose: () => {
                            window.location.reload(true);
                        }
                    });
                    return false;
                }
                else if (!(sizeInMB < 2)) {
                    Swal.fire({
                        title: "Upload Failed",
                        text: "Size exceeds 1MB",
                        icon: "error",
                        timer: 1500,
                        showConfirmButton: false,
                        didClose: () => {
                            window.location.reload(true);
                        }
                    });
                    return false;
                }
                else {


                    var fd = new FormData();
                    var files = $('#propic')[0].files[0];
                    fd.append('pro', files);
                    $.ajax({
                        type: 'post',
                        url: 'php/imguploads.php',
                        data: fd,
                        processData: false,
                        contentType: false,
                        success: function (ret) {
                            var res = ret.trim();

                            if (res == "1") {
                                // alert("Success");
                                Swal.fire({
                                    title: "Upload Successfull",
                                    text: "Profile Image Updated",
                                    icon: "success",
                                    timer: 1500,
                                    showConfirmButton: false,
                                    didClose: () => {
                                        window.location.reload(true);
                                    }
                                });
                            }
                            else {

                                Swal.fire({
                                    title: "Upload Failed",
                                    text: "Profile Image Failed",
                                    icon: "error",
                                    timer: 1500,
                                    showConfirmButton: false,
                                    didClose: () => {
                                        window.location.reload(true);
                                    }
                                });
                            }

                        }
                    });
                }
            }
        }


    }

    document.getElementById("blood").value = "<?php echo $user['blood'] ?>";
    document.getElementById("gender").value = "<?php echo $user['gender'] ?>";
    document.getElementById("department").value = "<?php echo $user['department'] ?>";

</script>


<?php

include 'footer.html';

?>