 <button class="scroll-top scroll-to-target" data-target="html">
     <span class="fal fa-angle-up"></span>
 </button>

 <footer class="main-footer">
     <div class="pattern-layer">
         <div class="pattern-1" style="background-image: url(assets/images/shape/shape-12.png);"></div>
         <div class="pattern-2" style="background-image: url(assets/images/shape/shape-13.png);"></div>
         <div class="pattern-3" style="background-image: url(assets/images/shape/shape-14.png);"></div>
     </div>
     <div class="auto-container">
         <div class="footer-top clearfix">
             <div class="line-shape" style="background-image: url(assets/images/shape/shape-11.png);"></div>
             <div class="text pull-left">
                 <h2>Please <span>Call Us</span> to Take an Extraordinary Service</h2>
             </div>
             <div class="support-box pull-right">
                 <a href="tel:+91 95859 75551"><i class="fas fa-phone"></i>+91 95859 75551</a>
             </div>
         </div>
         <div class="widget-section">
             <div class="row clearfix">
                 <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                     <div class="footer-widget logo-widget">
                         <figure class="footer-logo"><a href="index.php"><img src="assets/images/new-images/white-logo.webp" alt=""></a></figure>
                         <div class="text">
                             <p>Nostrud exertation ullamco labor nisi aliquip commodo duis.</p>
                         </div>
                         <div class="schedule-box">
                             <h6>Open Hours:</h6>
                             <ul class="list clearfix">
                                 <li>Mon - Sat: 9AM - 6PM.</li>
                                 <li>Sunday: Closed</li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                     <div class="footer-widget links-widget ml-20">
                         <div class="widget-title">
                             <h4>Usefull Link</h4>
                         </div>
                         <div class="widget-content">
                             <ul class="links-list clearfix">
                                 <li><a href="index.php">About Company</a></li>
                                 <li><a href="#category">Category</a></li>
                                 <li><a href="#service">Services</a></li>
                                 <li><a href="index.php">Contact Us</a></li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                     <div class="footer-widget contact-widget ">
                         <div class="widget-title">
                             <h4>Address</h4>
                         </div>
                         <div class="widget-content">
                             <ul class="info-list clearfix">
                                 <li>
                                     <i class="fal fa-map-marker-alt"></i>
                                     No.70, RR Layout, New Siddhapudhur, Siddhapudhur, Coimbatore – 641 044.
                                 </li>
                                 <li>
                                     <i class="fal fa-phone"></i>
                                     Call Us: <a href="tel:+919585975551">+91 95859 75551</a>
                                 </li>
                                 <li>
                                     <i class="fal fa-envelope-open-text"></i>
                                     <a href="mailto:sales@intellectaqua.com">sales@intellectaqua.com</a>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                     <div class="footer-widget subscribe-widget">
                         <div class="widget-title">
                             <h4>Head Office</h4>
                         </div>
                         <div class="location">
                             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3268.6275718462575!2d76.97477727409081!3d11.021064454635583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f62075f2e5c1%3A0xcd708f4b1d12085!2sMettur%20Transports%20(mSs%20Bus)%20-%20New%20Siddhapudhur!5e1!3m2!1sen!2sin!4v1770636204908!5m2!1sen!2sin" width="100%" height="180" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="footer-bottom">
         <div class="auto-container">
             <div class="bottom-inner">
                 <div class="copyright">
                     <p><a href="index.php">Intellect Aqua</a> &copy; 2026 All Right Reserved</p>
                 </div>
                 <ul class="social-links clearfix">
                     <li><a href="https://www.facebook.com/watertreatmentincoimbatore/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>

                     <li><a href="https://www.instagram.com/intellectaqua/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>

                     <li><a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x3ba859f6ae7b6957:0xabfc30acf587abd6?source=g.page.share" target="_blank"><i class="fa-solid fa-location-dot"></i></a></li>

                     <li><a href="https://in.pinterest.com/intellectaqua/_saved/" target="_blank"><i class="fa-brands fa-pinterest-p"></i></a></li>

                     <li><a href="https://www.youtube.com/@intellectaquaprivatelimite9084" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>

                     <li><a href="https://x.com/IntellectAqua" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                 </ul>
                 <ul class="footer-nav clearfix">
                     <li><a href="index.php">Terms of Service</a></li>
                     <li><a href="index.php">Privacy Policy</a></li>
                 </ul>
             </div>
         </div>
     </div>
 </footer>

 <script>
     window.addEventListener("scroll", function() {
         const header = document.querySelector(".mobile-header");
         if (window.scrollY > 80) {
             header.classList.add("sticky");
         } else {
             header.classList.remove("sticky");
         }
     });

     const popup = document.getElementById("enquiryPopup");
     const openButtons = document.querySelectorAll(".open-enquiry");
     const closeBtn = popup.querySelector(".close-btn"); // ✅ FIXED
     const overlay = popup.querySelector(".popup-overlay");

     openButtons.forEach(btn => {
         btn.addEventListener("click", () => {
             popup.style.display = "block";
         });
     });

     closeBtn.addEventListener("click", () => {
         popup.style.display = "none";
     });

     overlay.addEventListener("click", () => {
         popup.style.display = "none";
     });
 </script>

 <script src="assets/js/jquery.js"></script>
 <script src="assets/js/popper.min.js"></script>
 <script src="assets/js/bootstrap.min.js"></script>
 <script src="assets/js/owl.js"></script>
 <script src="assets/js/wow.js"></script>
 <script src="assets/js/validation.js"></script>
 <script src="assets/js/jquery.fancybox.js"></script>
 <script src="assets/js/appear.js"></script>
 <script src="assets/js/scrollbar.js"></script>
 <script src="assets/js/jquery-ui.js"></script>
 <script src="assets/js/pagenav.js"></script>
 <script src="assets/js/jquery.nice-select.min.js"></script>
 <script src="assets/js/script.js"></script>