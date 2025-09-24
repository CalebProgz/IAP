<?php
require 'ClassAutoLoad.php';

// Handle form submission
if(isset($_POST['send_support'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // Here you would typically send an email or save to database
    // For now, we'll just show a success message
    $ObjFncs->setMsg('msg', 'Thank you for your message! We will get back to you within 24 hours.', 'success');
}

$ObjLayout->header($conf);
$ObjLayout->navbar($conf);
$ObjLayout->banner($conf);
?>
            <div class="row">
               <div class="col-md-8">
                  <div class="p-5 bg-white rounded-3 shadow">
                     <h1 class="text-custom-black mb-4">Get Support</h1>
                     <p class="lead text-custom-black">Need help with your website or have questions? We're here to help!</p>
                     
                     <div class="row mb-5">
                        <div class="col-md-6">
                           <h4 class="text-custom-red mb-3">🕒 Support Hours</h4>
                           <ul class="list-unstyled">
                              <li><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</li>
                              <li><strong>Saturday:</strong> 10:00 AM - 4:00 PM</li>
                              <li><strong>Sunday:</strong> Emergency support only</li>
                           </ul>
                        </div>
                        <div class="col-md-6">
                           <h4 class="text-custom-red mb-3">📞 Contact Information</h4>
                           <ul class="list-unstyled">
                              <li><strong>Email:</strong> support@trialweb.com</li>
                              <li><strong>Phone:</strong> +1 (555) 123-4567</li>
                              <li><strong>Live Chat:</strong> Available on website</li>
                           </ul>
                        </div>
                     </div>
                     
                     <h3 class="text-custom-red mb-4">Send us a Message</h3>
                     <?php print $ObjFncs->getMsg('msg'); ?>
                     <form method="POST" action="">
                        <div class="row">
                           <div class="col-md-6">
                              <div class="mb-3">
                                 <label for="name" class="form-label">Your Name</label>
                                 <input type="text" class="form-control" id="name" name="name" required>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="mb-3">
                                 <label for="email" class="form-label">Email Address</label>
                                 <input type="email" class="form-control" id="email" name="email" required>
                              </div>
                           </div>
                        </div>
                        <div class="mb-3">
                           <label for="subject" class="form-label">Subject</label>
                           <select class="form-select" id="subject" name="subject" required>
                              <option value="">Choose a topic...</option>
                              <option value="technical">Technical Support</option>
                              <option value="billing">Billing Question</option>
                              <option value="general">General Inquiry</option>
                              <option value="quote">Request Quote</option>
                           </select>
                        </div>
                        <div class="mb-4">
                           <label for="message" class="form-label">Message</label>
                           <textarea class="form-control" id="message" name="message" rows="5" placeholder="Describe your question or issue..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom-primary btn-lg" name="send_support">Send Message</button>
                     </form>
                  </div>
               </div>
               
               <div class="col-md-4">
                  <div class="p-4 card-custom-red text-white rounded-3 mb-4">
                     <h4 class="mb-3">🚨 Emergency Support</h4>
                     <p>For critical website issues that need immediate attention:</p>
                     <button class="btn btn-outline-light btn-lg w-100">Call Emergency Line</button>
                  </div>
                  
                  <div class="p-4 bg-white rounded-3 shadow">
                     <h4 class="text-custom-black mb-3">💡 Self-Help Resources</h4>
                     <ul class="list-unstyled">
                        <li class="mb-2">
                           <a href="#" class="text-decoration-none">📚 Knowledge Base</a>
                        </li>
                        <li class="mb-2">
                           <a href="#" class="text-decoration-none">🎥 Video Tutorials</a>
                        </li>
                        <li class="mb-2">
                           <a href="#" class="text-decoration-none">❓ FAQ Section</a>
                        </li>
                        <li class="mb-2">
                           <a href="#" class="text-decoration-none">🔧 Troubleshooting Guide</a>
                        </li>
                     </ul>
                  </div>
                  
                  <div class="p-4 card-custom-black text-white rounded-3 mt-4">
                     <h4 class="mb-3">📈 Maintenance Plans</h4>
                     <p>Keep your website running smoothly with our maintenance packages.</p>
                     <ul class="small">
                        <li>Regular updates & backups</li>
                        <li>Security monitoring</li>
                        <li>Performance optimization</li>
                        <li>Priority support</li>
                     </ul>
                     <button class="btn btn-outline-light">Learn More</button>
                  </div>
               </div>
            </div>
<?php
$ObjLayout->footer($conf);
?>