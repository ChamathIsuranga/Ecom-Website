<?php
   require('top.inc.php');
   isAdmin();
   $msg = '';

   if (isset($_POST['submit'])) {
       $name = get_safe_value($con, $_POST['name']);
       $email = get_safe_value($con, $_POST['email']);
       $mobile = get_safe_value($con, $_POST['mobile']);
       $password = get_safe_value($con, $_POST['password']);

       // Check if email already exists
       $check_sql = "SELECT * FROM users WHERE email='$email'";
       $check_res = mysqli_query($con, $check_sql);
       if (mysqli_num_rows($check_res) > 0) {
           $msg = "Email already exists";
       } else {
           $added_on = date('Y-m-d H:i:s');
           $sql = "INSERT INTO users(name, email, mobile, password, added_on) VALUES('$name', '$email', '$mobile', '$password', '$added_on')";
           if (mysqli_query($con, $sql)) {
               ?>
               <script>
                   window.location.href = 'users.php';
               </script>
               <?php
               exit();
           } else {
               $msg = "Error adding user: " . mysqli_error($con);
           }
       }
   }
   ?>
   <div class="content pb-0">
       <div class="animated fadeIn">
           <div class="row">
               <div class="col-lg-12">
                   <div class="card">
                       <div class="card-header"><strong>Add User</strong></div>
                       <form method="post">
                           <div class="card-body card-block">
                               <div class="form-group">
                                   <label for="name" class="form-control-label">Name</label>
                                   <input type="text" name="name" placeholder="Enter name" class="form-control" required>
                               </div>
                               <div class="form-group">
                                   <label for="email" class="form-control-label">Email</label>
                                   <input type="email" name="email" placeholder="Enter email" class="form-control" required>
                               </div>
                               <div class="form-group">
                                   <label for="mobile" class="form-control-label">Mobile</label>
                                   <input type="text" name="mobile" placeholder="Enter mobile" class="form-control" required>
                               </div>
                               <div class="form-group">
                                   <label for="password" class="form-control-label">Password</label>
                                   <input type="password" name="password" placeholder="Enter password" class="form-control" required>
                               </div>
                               <button id="payment-button" name="submit" type="submit" class="btn btn-lg btn-info btn-block">
                                   <span id="payment-button-amount">Submit</span>
                               </button>
                               <div class="field_error"><?php echo $msg; ?></div>
                           </div>
                       </form>
                   </div>
               </div>
           </div>
       </div>
   </div>
   <?php
   require('footer.inc.php');
   ?>