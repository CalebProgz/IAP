<?php
require 'ClassAutoLoad.php';
$ObjLayout->header($conf);
$ObjLayout->navbar($conf);
$ObjLayout->banner($conf);
?>
            <div class="row">
               <div class="col-md-12">
                  <div class="p-5 bg-white rounded-3 shadow">
                     <h1 class="text-custom-black mb-4">Web Development Services</h1>
                     
                     <div class="row mb-5">
                        <div class="col-md-8">
                           <p class="lead text-custom-black">At TrialWeb, we specialize in creating modern, responsive websites that drive results for your business.</p>
                           
                           <h3 class="text-custom-red mt-4 mb-3">Our Technologies</h3>
                           <div class="row">
                              <div class="col-md-6">
                                 <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Frontend:</strong> HTML5, CSS3, JavaScript, Bootstrap</li>
                                    <li class="mb-2"><strong>Backend:</strong> PHP, MySQL, Node.js</li>
                                    <li class="mb-2"><strong>Frameworks:</strong> Laravel, React, Vue.js</li>
                                    <li class="mb-2"><strong>Tools:</strong> Git, Docker, VS Code</li>
                                 </ul>
                              </div>
                              <div class="col-md-6">
                                 <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Responsive Design</strong> 📱</li>
                                    <li class="mb-2"><strong>SEO Optimization</strong> 🔍</li>
                                    <li class="mb-2"><strong>Performance Optimization</strong> ⚡</li>
                                    <li class="mb-2"><strong>Security Best Practices</strong> 🔒</li>
                                 </ul>
                              </div>
                           </div>
                           
                           <h3 class="text-custom-red mt-4 mb-3">What We Offer</h3>
                           <div class="row">
                              <div class="col-md-6">
                                 <div class="p-3 mb-3 bg-light rounded">
                                    <h5>🌐 Business Websites</h5>
                                    <p>Professional corporate websites that represent your brand effectively.</p>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="p-3 mb-3 bg-light rounded">
                                    <h5>🛒 E-commerce Solutions</h5>
                                    <p>Complete online stores with payment integration and inventory management.</p>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="p-3 mb-3 bg-light rounded">
                                    <h5>📱 Web Applications</h5>
                                    <p>Custom web apps tailored to your specific business requirements.</p>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="p-3 mb-3 bg-light rounded">
                                    <h5>🎨 Landing Pages</h5>
                                    <p>High-converting landing pages for your marketing campaigns.</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="p-4 card-custom-red text-white rounded">
                              <h4 class="mb-3">Ready to Start?</h4>
                              <p>Get a free consultation and quote for your project.</p>
                              <button class="btn btn-outline-light btn-lg w-100" onclick="window.location.href='signup.php'">Get Started</button>
                           </div>
                        </div>
                     </div>
                     
                     <div class="row">
                        <div class="col-md-12">
                           <h3 class="text-custom-red mb-3">Our Development Process</h3>
                           <div class="row">
                              <div class="col-md-3 text-center mb-4">
                                 <div class="p-3">
                                    <span style="font-size: 3rem;">💡</span>
                                    <h5 class="mt-2">1. Planning</h5>
                                    <p>We analyze your requirements and create a detailed project plan.</p>
                                 </div>
                              </div>
                              <div class="col-md-3 text-center mb-4">
                                 <div class="p-3">
                                    <span style="font-size: 3rem;">🎨</span>
                                    <h5 class="mt-2">2. Design</h5>
                                    <p>Creating wireframes and mockups that match your brand identity.</p>
                                 </div>
                              </div>
                              <div class="col-md-3 text-center mb-4">
                                 <div class="p-3">
                                    <span style="font-size: 3rem;">⚙️</span>
                                    <h5 class="mt-2">3. Development</h5>
                                    <p>Building your website with clean, efficient, and scalable code.</p>
                                 </div>
                              </div>
                              <div class="col-md-3 text-center mb-4">
                                 <div class="p-3">
                                    <span style="font-size: 3rem;">🚀</span>
                                    <h5 class="mt-2">4. Launch</h5>
                                    <p>Testing, deployment, and ongoing support for your website.</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
<?php
$ObjLayout->footer($conf);
?>