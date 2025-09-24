<?php
class forms {
    public function signup($conf, $ObjFncs) {
      $err = $ObjFncs->getMsg('errors'); print $ObjFncs->getMsg('msg');
 ?>
            <div class="text-center mb-4">
                <h2 class="text-custom-black">Create Account</h2>
                <p class="text-muted">Join TrialWeb today</p>
            </div>
<form action='' method='post' autocomplete="off">
  <div class="mb-3">
    <label for="fullname" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="fullname" name="fullname" aria-describedby="fullnameHelp" maxlength="50" placeholder="Enter your full name" value="<?php echo (isset($_SESSION['fullname'])) ? $_SESSION['fullname'] : ''; unset($_SESSION['fullname']); ?>" required>
    <?php echo (isset($err['fullname_error'])) ? "<div id='fullnameHelp' class='alert alert-danger'>".$err['fullname_error']."</div>" : ''; ?>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Email Address</label>
    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" maxlength="100" placeholder="Enter your email" value="<?php echo (isset($_SESSION['email'])) ? $_SESSION['email'] : ''; unset($_SESSION['email']); ?>" required>
    <?php echo (isset($err['mailFormat_error'])) ? "<div id='emailHelp' class='alert alert-danger'>".$err['mailFormat_error']."</div>" : ''; ?>
    <?php echo (isset($err['mailDomain_error'])) ? "<div id='emailHelp' class='alert alert-danger'>".$err['mailDomain_error']."</div>" : ''; ?>
  </div>
  <div class="mb-4">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" value="<?php echo (isset($_SESSION['password'])) ? $_SESSION['password'] : ''; unset($_SESSION['password']); ?>" required>
    <?php echo (isset($err['password_length_error'])) ? "<div id='passwordHelp' class='alert alert-danger'>".$err['password_length_error']."</div>" : ''; ?>
  </div>
  <div class="d-grid mb-3">
    <?php echo $this->submit_button('Create Account', 'signup'); ?>
  </div>
  <div class="text-center">
    <a href='signin.php' class="text-decoration-none">Already have an account? <span class="text-custom-red">Sign In</span></a>
  </div>
</form>
<?php
    }
    private function submit_button($value, $name) {
        return "<button type='submit' class='btn btn-custom-primary w-100' name='$name'>$value</button>";
    }
    public function signin($conf, $ObjFncs) {
      $err = $ObjFncs->getMsg('errors'); print $ObjFncs->getMsg('msg');
?>
            <div class="text-center mb-4">
                <h2 class="text-custom-black">Welcome Back</h2>
                <p class="text-muted">Sign in to your account</p>
            </div>
<form action='' method='post' autocomplete="off">
  <div class="mb-3">
    <label for="email" class="form-label">Email Address</label>
    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Enter your email" value="<?php echo (isset($_SESSION['signin_email'])) ? $_SESSION['signin_email'] : ''; unset($_SESSION['signin_email']); ?>" required>
    <?php echo (isset($err['signin_email_error'])) ? "<div id='emailHelp' class='alert alert-danger'>".$err['signin_email_error']."</div>" : ''; ?>
  </div>
  <div class="mb-4">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
    <?php echo (isset($err['signin_password_error'])) ? "<div id='passwordHelp' class='alert alert-danger'>".$err['signin_password_error']."</div>" : ''; ?>
  </div>
  <div class="d-grid mb-3">
    <?php echo $this->submit_button('Sign In', 'signin'); ?>
  </div>
  <div class="text-center">
    <a href='signup.php' class="text-decoration-none">Don't have an account? <span class="text-custom-red">Sign Up</span></a>
  </div>
</form>
<?php
    }
}   
