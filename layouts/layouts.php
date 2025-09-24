<?php
class layouts {
    public function header($conf) {
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
      <meta name="generator" content="Astro v5.13.2">
      <title><?php echo $conf['site_name']; ?></title>
      <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
      <meta name="theme-color" content="#DC2626">
      <style>
         :root {
            --primary-red: #DC2626;
            --dark-red: #991B1B;
            --warm-black: #1F2937;
            --light-gray: #F9FAFB;
            --text-gray: #6B7280;
         }
         
         /* Custom navbar styling */
         .navbar-custom {
            background: linear-gradient(135deg, var(--warm-black) 0%, #374151 100%) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
            min-height: 80px;
         }
         
         /* Brand styling */
         .navbar-brand-custom {
            font-size: 2.5rem !important;
            font-weight: 900 !important;
            background: linear-gradient(45deg, var(--primary-red), #EF4444, #FF6B6B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 40px rgba(220, 38, 38, 0.4);
            letter-spacing: 2px;
            transition: all 0.3s ease;
            text-decoration: none !important;
         }
         
         .navbar-brand-custom:hover {
            transform: scale(1.05);
            text-shadow: 0 0 60px rgba(220, 38, 38, 0.6);
            filter: drop-shadow(0 4px 8px rgba(220, 38, 38, 0.3));
         }
         
         /* Responsive brand sizing */
         @media (max-width: 768px) {
            .navbar-brand-custom {
               font-size: 2rem !important;
               letter-spacing: 1px;
            }
         }
         
         @media (max-width: 480px) {
            .navbar-brand-custom {
               font-size: 1.8rem !important;
               letter-spacing: 0.5px;
            }
         }
         
         /* Button styling */
         .btn-custom-primary {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
         }
         
         .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
            background: linear-gradient(135deg, var(--dark-red), var(--primary-red));
         }
         
         /* Card styling */
         .card-custom-red {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(220, 38, 38, 0.2);
         }
         
         .card-custom-black {
            background: linear-gradient(135deg, var(--warm-black), #374151);
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(31, 41, 55, 0.3);
         }
         
         .card-custom-white {
            background: white;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
         }
         
         /* Hero section */
         .hero-custom {
            background: linear-gradient(135deg, var(--light-gray) 0%, #E5E7EB 100%);
            border: 2px solid #E5E7EB;
            border-radius: 16px;
         }
         
         /* Text colors */
         .text-custom-red { color: var(--primary-red) !important; }
         .text-custom-black { color: var(--warm-black) !important; }
         .bg-custom-light { background-color: var(--light-gray) !important; }
      </style>
   </head>
   <body>
<?php
    }
    public function navbar($conf) {
    ?>
      <main>
         <div class="container py-4">
            <header class="pb-3 mb-4 border-bottom">
               <nav class="navbar navbar-expand-lg navbar-dark navbar-custom rounded-3" aria-label="Main navigation">
                  <div class="container-fluid px-3">
                     <div class="w-100 d-flex justify-content-center">
                        <!-- Centered Brand -->
                        <a class="navbar-brand navbar-brand-custom" href="./" style="font-size: 2.5rem; margin: 0;">
                           ⚡ <?php echo $conf['site_name']; ?>
                        </a>
                     </div>
                  </div>
               </nav>
            </header>
    <?php
    }
    public function banner($conf) {
    ?>
            <div class="p-5 mb-4 hero-custom">
               <div class="container-fluid py-4">
                  <h1 class="display-4 fw-bold text-custom-black">Welcome to <span class="text-custom-red"><?php echo $conf['site_name']; ?></span></h1>
                  <p class="col-md-8 fs-4 text-custom-black">Your trusted partner for web development solutions. Build amazing websites with modern technologies and expert guidance.</p>
                  <button class="btn btn-custom-primary btn-lg" type="button" onclick="window.location.href='signup.php'">🚀 Get Started Today</button> 
               </div>
            </div>
    <?php
    }
    public function content($conf) {
    ?>
            <div class="row align-items-md-stretch mb-4">
               <div class="col-md-4 mb-4">
                  <div class="h-100 p-4 text-white card-custom-red">
                     <h3><span class="me-2">💻</span>Web Development</h3>
                     <p>Modern, responsive websites built with the latest technologies. From simple landing pages to complex web applications.</p>
                     <button class="btn btn-outline-light" type="button" onclick="window.location.href='web-development.php'">Learn More</button> 
                  </div>
               </div>
               <div class="col-md-4 mb-4">
                  <div class="h-100 p-4 text-white card-custom-black">
                     <h3><span class="me-2">🎨</span>UI/UX Design</h3>
                     <p>Beautiful, user-friendly designs that engage your audience and drive conversions. Professional design services.</p>
                     <button class="btn btn-outline-light" type="button" onclick="window.location.href='portfolio.php'">View Portfolio</button> 
                  </div>
               </div>
               <div class="col-md-4 mb-4">
                  <div class="h-100 p-4 text-custom-black card-custom-white">
                     <h3><span class="me-2">⚙️</span>Maintenance</h3>
                     <p>Keep your website running smoothly with our maintenance services. Updates, security, and performance optimization.</p>
                     <button class="btn btn-custom-primary" type="button" onclick="window.location.href='get-support.php'">Get Support</button> 
                  </div>
               </div>
            </div>
            
            <div class="row mt-4">
               <div class="col-md-12">
                  <div class="p-5 card-custom-white">
                     <h2 class="text-center mb-4 text-custom-black">Why Choose <span class="text-custom-red">TrialWeb</span>?</h2>
                     <div class="row">
                        <div class="col-md-3 text-center mb-4">
                           <div class="mb-3">
                              <span style="font-size: 3rem;">📱</span>
                           </div>
                           <h4 class="text-custom-red">Responsive</h4>
                           <p class="text-custom-black">Mobile-first design approach</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                           <div class="mb-3">
                              <span style="font-size: 3rem;">⚡</span>
                           </div>
                           <h4 class="text-custom-red">Fast</h4>
                           <p class="text-custom-black">Optimized for speed and performance</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                           <div class="mb-3">
                              <span style="font-size: 3rem;">🔒</span>
                           </div>
                           <h4 class="text-custom-red">Secure</h4>
                           <p class="text-custom-black">Built with security best practices</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                           <div class="mb-3">
                              <span style="font-size: 3rem;">🎯</span>
                           </div>
                           <h4 class="text-custom-red">Professional</h4>
                           <p class="text-custom-black">Expert development team</p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
    <?php
    }
    public function form_frame($conf, $ObjForm, $ObjFncs) {
    ?>
            <div class="row justify-content-center">
               <div class="col-md-6 col-lg-4">
                  <div class="p-4 bg-white rounded-3 shadow">
<?php if(basename($_SERVER['PHP_SELF']) == 'signup.php'){$ObjForm->signup($conf, $ObjFncs); }else{$ObjForm->signin($conf, $ObjFncs); } ?>
                  </div>
               </div>
            </div>
    <?php
    }
    public function simple_banner($conf) {
    ?>
            <div class="mb-4">
               <!-- Minimal spacing only -->
            </div>
    <?php
    }
    public function footer($conf) {
?>
            <footer class="pt-3 mt-4 text-body-secondary border-top">
               Copyright &copy; - <?php print $conf['site_name'] . " " . date("Y"); ?>
            </footer>
         </div>
      </main>
<script src="js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
   </body>
</html>
<?php
    }
}