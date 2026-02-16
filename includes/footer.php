<?php 
$footer_about_us = $con->query("SELECT * FROM footer_about_us WHERE id = 1");
$row = $footer_about_us->fetch_assoc();
$footer_heading = $row['primary_heading'];
$footer_description = $row['description'];
?>
<!-- Footer - Updated to Multi-Column Structure (Similar to rjdigitalcomputer.com) -->
    <footer class="bg-gray-800 mt-10 py-10 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Footer Main Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 border-b border-gray-700 pb-8">
                
                <!-- Col 1: About Institution -->
                <div class="col-span-1">
                    <h4 class="text-xl font-bold text-white mb-4 border-b border-secondary pb-2"><?php echo $footer_heading; ?></h4>
                    <p class="text-sm leading-relaxed">
                        <?php echo $footer_description; ?>
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <?php
                        $links = $con->query("SELECT * FROM links where type = 'legal_links' ORDER BY id ASC");
                    
                        if ($links && $links->num_rows > 0) {
                            while ($row = $links->fetch_assoc()) {
                        ?>
                            <li>
                                <a href="<?php echo $row['link']; ?>" 
                                   class="hover:text-white transition duration-150 flex items-center">
                                    <i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-secondary"></i>
                                    <?php echo $row['label']; ?>
                                </a>
                            </li>
                        <?php
                            }
                        }
                        ?>
                    </ul>

                </div>

                <!-- Col 3: Login Portals -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Our Portals</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?= BASE_URL ?>admin" class="hover:text-white transition duration-150 flex items-center"><i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-secondary"></i> Admin Login</a></li>
                        <li><a href="<?= BASE_URL ?>center_login.php" class="hover:text-white transition duration-150 flex items-center"><i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-secondary"></i> Center Login</a></li>
                        <li><a href="<?= BASE_URL ?>student_login.php" class="hover:text-white transition duration-150 flex items-center"><i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-secondary"></i> Student Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>enrollment_verification.php" class="hover:text-white transition duration-150 flex items-center"><i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-secondary"></i> Student Verfication</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact Info -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Contact Info</h4>
                    <address class="space-y-3 text-sm not-italic">
                        <div class="flex items-start">
                            <i data-lucide="map-pin" class="w-5 h-5 mr-3 mt-1 text-secondary flex-shrink-0"></i>
                            <p><?php echo $headerAddress; ?></p>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="mail" class="w-5 h-5 mr-3 text-secondary"></i>
                            <a href="mailto:<?=$headerEmail?>" class="hover:text-white"><?=$headerEmail?></a>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="phone" class="w-5 h-5 mr-3 text-secondary"></i>
                            <a href="tel:+91<?=$headerMobile?>" class="hover:text-white"> <?=$headerMobile?></a>
                        </div>
                    </address>
                </div>
            </div>

            <!-- Copyright Row -->
            <div class="flex flex-col sm:flex-row justify-between items-center text-center sm:text-left pt-4">
                <p class="text-sm text-gray-500">&copy; 2025 <?php echo $webTitle; ?>. All rights reserved.</p>
                <p class="text-sm text-gray-500 mt-2 sm:mt-0">Design by WebfireDegitech</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        const menuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

if (menuButton && mobileMenu) {
    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
    });
}



        // JavaScript for dynamic content slider
        let currentSlide = 0;
        let slides = [];
        let dotsContainer = null;
        let slideInterval = null;
        const intervalTime = 5000; // Change slide every 5 seconds

        function createDots() {
            dotsContainer.innerHTML = ''; // Clear existing dots
            slides.forEach((_, index) => {
                const dot = document.createElement('span');
                dot.classList.add(
                    'dot', 'w-3', 'h-3', 'bg-white', 'rounded-full', 'cursor-pointer', 
                    'hover:bg-opacity-80', 'transition', 'duration-150'
                );
                dot.setAttribute('data-slide-index', index);
                // The first slide will be marked active after creation in showSlide(0)
                dot.classList.add(index === 0 ? 'bg-opacity-100' : 'bg-opacity-50'); 
                
                dot.addEventListener('click', (e) => {
                    const index = parseInt(e.target.dataset.slideIndex);
                    currentSlide = index;
                    showSlide(currentSlide);
                    // Reset interval on manual interaction
                    clearInterval(slideInterval);
                    slideInterval = setInterval(nextSlide, intervalTime);
                });
                dotsContainer.appendChild(dot);
            });
        }

        // function showSlide(index) {
        //     // Only proceed if there are slides
        //     if (slides.length === 0) return;

        //     // Calculate the correct index wrapping around
        //     const adjustedIndex = (index + slides.length) % slides.length;

        //     // Hide all slides and set dot opacity to 50%
        //     slides.forEach(slide => {
        //         slide.classList.remove('active');
        //     });
        //     const dots = document.querySelectorAll('#slider-dots-container .dot');
        //     dots.forEach(dot => {
        //         dot.classList.remove('bg-opacity-100');
        //         dot.classList.add('bg-opacity-50');
        //     });

        //     // Show the active slide and set active dot opacity to 100%
        //     slides[adjustedIndex].classList.add('active');
            
        //     if (dots.length > 0) {
        //         dots[adjustedIndex].classList.remove('bg-opacity-50');
        //         dots[adjustedIndex].classList.add('bg-opacity-100');
        //     }
        //     currentSlide = adjustedIndex;
        // }

        // function nextSlide() {
        //     showSlide(currentSlide + 1);
        // }

        function initSlider() {
    const mainSlider = document.getElementById('main-slider');
    if (!mainSlider) return; // 👈 prevents homepage crash

    const slides = mainSlider.querySelectorAll('.slider-item');
    const dotsContainer = document.getElementById('slider-dots-container');

    if (slides.length > 0) {
        createDots();
        showSlide(0);
        slideInterval = setInterval(nextSlide, intervalTime);
    } else {
        mainSlider.style.display = 'none';
    }
}


        // Initialize the slider once the DOM is ready
        document.addEventListener('DOMContentLoaded', initSlider);
    </script>
    <!-- Phone Call Floating Button (Left Side) -->
<a href="tel:+91<?=$headerMobile?>"
   class="fixed bottom-6 left-6 z-50 flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full shadow-lg hover:bg-blue-700 transition duration-300"
   aria-label="Call Now">
   
   <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-6 h-6">
     <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1v3.5a1 1 0 01-1 1C10.07 21 3 13.93 3 5a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.01l-2.2 2.2z"/>
   </svg>
</a>

    <!-- WhatsApp Floating Button -->
<a href="https://wa.me/91<?=$headerMobile?>"
   target="_blank"
   class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-green-500 rounded-full shadow-lg hover:bg-green-600 transition duration-300"
   aria-label="WhatsApp Call">
   
   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="white" class="w-7 h-7">
     <path d="M19.11 17.49c-.27-.14-1.6-.79-1.85-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.32.2-.59.07-.27-.14-1.15-.42-2.19-1.34-.81-.72-1.36-1.6-1.52-1.87-.16-.27-.02-.41.12-.55.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.14-.61-1.47-.84-2.02-.22-.53-.45-.46-.61-.47h-.52c-.18 0-.48.07-.73.34-.25.27-.96.94-.96 2.29s.98 2.65 1.11 2.83c.14.18 1.93 2.95 4.67 4.13.65.28 1.15.45 1.54.58.65.21 1.24.18 1.71.11.52-.08 1.6-.65 1.82-1.28.23-.63.23-1.17.16-1.28-.07-.11-.25-.18-.52-.32z"/>
     <path d="M16.04 2.67c-7.39 0-13.39 6-13.39 13.39 0 2.36.62 4.67 1.8 6.71L2 30l7.42-2.36a13.3 13.3 0 006.62 1.78c7.39 0 13.39-6 13.39-13.39S23.43 2.67 16.04 2.67zm0 24.19c-2.12 0-4.2-.56-6.02-1.63l-.43-.25-4.41 1.4 1.43-4.29-.28-.44a10.02 10.02 0 01-1.55-5.37c0-5.52 4.49-10.01 10.01-10.01s10.01 4.49 10.01 10.01-4.49 10.01-10.01 10.01z"/>
   </svg>
</a>

</body>
</html>