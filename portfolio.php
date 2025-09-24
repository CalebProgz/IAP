<?php
require 'ClassAutoLoad.php';
$ObjLayout->header($conf);
$ObjLayout->navbar($conf);
$ObjLayout->banner($conf);
?>
            <div class="row">
               <div class="col-md-12">
                  <div class="p-5 bg-white rounded-3 shadow">
                     <h1 class="text-custom-black mb-4">Our Portfolio</h1>
                     <p class="lead text-custom-black mb-5">Discover our latest projects and see what we can create for you.</p>
                     
                     <div class="row mb-5">
                        <div class="col-md-4 mb-4">
                           <div class="card h-100 shadow-sm">
                              <div class="p-4 card-custom-red text-white">
                                 <h5>🏢 Corporate Website</h5>
                                 <p class="mb-0">Modern business website with CMS</p>
                              </div>
                              <div class="card-body">
                                 <h6 class="card-title">TechCorp Solutions</h6>
                                 <p class="card-text">A responsive corporate website built with PHP and MySQL, featuring a custom CMS for easy content management.</p>
                                 <div class="mb-3">
                                    <span class="badge bg-secondary me-1">PHP</span>
                                    <span class="badge bg-secondary me-1">MySQL</span>
                                    <span class="badge bg-secondary me-1">Bootstrap</span>
                                    <span class="badge bg-secondary">JavaScript</span>
                                 </div>
                                 <button class="btn btn-custom-primary">View Details</button>
                              </div>
                           </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                           <div class="card h-100 shadow-sm">
                              <div class="p-4 card-custom-black text-white">
                                 <h5>🛒 E-commerce Store</h5>
                                 <p class="mb-0">Full-featured online shopping platform</p>
                              </div>
                              <div class="card-body">
                                 <h6 class="card-title">StyleHub Fashion</h6>
                                 <p class="card-text">Complete e-commerce solution with payment gateway integration, inventory management, and order tracking.</p>
                                 <div class="mb-3">
                                    <span class="badge bg-secondary me-1">Laravel</span>
                                    <span class="badge bg-secondary me-1">Vue.js</span>
                                    <span class="badge bg-secondary me-1">Stripe</span>
                                    <span class="badge bg-secondary">MySQL</span>
                                 </div>
                                 <button class="btn btn-custom-primary">View Details</button>
                              </div>
                           </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                           <div class="card h-100 shadow-sm">
                              <div class="p-4 card-custom-white text-custom-black" style="border: 2px solid var(--primary-red);">
                                 <h5>📱 Mobile App Landing</h5>
                                 <p class="mb-0">App showcase and download page</p>
                              </div>
                              <div class="card-body">
                                 <h6 class="card-title">FitTracker Pro</h6>
                                 <p class="card-text">Responsive landing page for a fitness app with animations, testimonials, and app store integration.</p>
                                 <div class="mb-3">
                                    <span class="badge bg-secondary me-1">HTML5</span>
                                    <span class="badge bg-secondary me-1">CSS3</span>
                                    <span class="badge bg-secondary me-1">JavaScript</span>
                                    <span class="badge bg-secondary">GSAP</span>
                                 </div>
                                 <button class="btn btn-custom-primary">View Details</button>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="row mb-5">
                        <div class="col-md-6 mb-4">
                           <div class="card h-100 shadow-sm">
                              <div class="p-4 text-custom-black">
                                 <h5>🎓 Educational Platform</h5>
                                 <p class="card-text">Learning management system with course creation, student progress tracking, and interactive quizzes.</p>
                                 <div class="mb-3">
                                    <span class="badge bg-secondary me-1">React</span>
                                    <span class="badge bg-secondary me-1">Node.js</span>
                                    <span class="badge bg-secondary me-1">MongoDB</span>
                                    <span class="badge bg-secondary">Socket.io</span>
                                 </div>
                                 <button class="btn btn-custom-primary">View Details</button>
                              </div>
                           </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                           <div class="card h-100 shadow-sm">
                              <div class="p-4 text-custom-black">
                                 <h5>🏥 Healthcare Dashboard</h5>
                                 <p class="card-text">Patient management system for healthcare providers with appointment scheduling and medical records.</p>
                                 <div class="mb-3">
                                    <span class="badge bg-secondary me-1">PHP</span>
                                    <span class="badge bg-secondary me-1">Laravel</span>
                                    <span class="badge bg-secondary me-1">MySQL</span>
                                    <span class="badge bg-secondary">Chart.js</span>
                                 </div>
                                 <button class="btn btn-custom-primary">View Details</button>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="row">
                        <div class="col-md-12 text-center">
                           <h3 class="text-custom-red mb-3">Ready to Start Your Project?</h3>
                           <p class="lead mb-4">Let's discuss your ideas and bring them to life!</p>
                           <div class="d-flex justify-content-center gap-3">
                              <button class="btn btn-custom-primary btn-lg" onclick="window.location.href='signup.php'">Start Your Project</button>
                              <button class="btn btn-outline-secondary btn-lg" onclick="window.location.href='get-support.php'">Contact Us</button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
<?php
$ObjLayout->footer($conf);
?>