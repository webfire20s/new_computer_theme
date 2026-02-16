<?php
   include 'includes/header.php';
   
   $page_id = isset($_GET['page_id'])?$_GET['page_id']:1;
   $pages = $con->query("SELECT * FROM `his_page` WHERE `id` = '".$page_id."'")->fetch_assoc();
   $content = $pages['content'];    
   $page_id = $pages['id'];
   define('DEFAULT_PAGE','1');
	$page_header = $pages['page_header'];   
   ?>
<?php
   if (DEFAULT_PAGE == $page_id) {
      
           ?>
           <style>
/* Default: 1280x720 (16:9) */
.slider-16x9 {
    aspect-ratio: 16 / 9;
    width: 100%;
    max-height: 720px; /* optional safety */
}

/* If you ever want 1920x600 */
.slider-32x10 {
    aspect-ratio: 32 / 10;
}

/* If you want square slider */
.slider-1x1 {
    aspect-ratio: 1 / 1;
}
</style>

    <!-- Main Content Layout -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- 1. SLIDER (Image Banners) - Full Width -->
        <!-- Alpine.js Slider -->
<div 
  x-data="slider()" 
  class="relative overflow-hidden rounded-xl shadow-lg slider-16x9">
    <!-- Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div 
            x-show="current === index" 
            x-transition:enter="transition-opacity duration-700" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-700"
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-center bg-cover"
            :style="'background-image: url('+slide+')'">
            <a href="#" class="absolute inset-0 z-10">
                <span class="sr-only">Slide content link</span>
            </a>
        </div>
    </template>

    <!-- Dots -->
    <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-20">
        <template x-for="(slide, index) in slides" :key="index">
            <button 
                @click="goToSlide(index)" 
                :class="{'bg-white': current === index, 'bg-white/50': current !== index}" 
                class="w-3 h-3 rounded-full transition">
            </button>
        </template>
    </div>
</div>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function slider() {
    return {
        current: 0,
        slides: [
            <?php
            $sliders = $con->query("SELECT * FROM sliders");
            $arr = [];
            while($sl = $sliders->fetch_assoc()){
                $arr[] = "'/uploads/".htmlspecialchars($sl['image'], ENT_QUOTES)."'";
            }
            echo implode(',', $arr);
            ?>
        ],
        interval: null,

        init() {
            if (!this.slides.length) {
                console.warn('No slides found for homepage slider');
                return;
            }
            this.startAutoplay();
        },

        startAutoplay() {
            this.interval = setInterval(() => {
                this.current = (this.current + 1) % this.slides.length;
            }, 4000);
        },

        goToSlide(index) {
            if (this.slides.length) {
                this.current = index;
            }
        }
    }
}
</script>


        <!-- 2. PRIMARY CONTENT ROW 1: (3 Columns with Stacked Content) -->
        <div class="equal-height-grid">

            <!-- COLUMN 1: Center Name and QR Code (Stacked) -->
            <div class="stack-col flex flex-col h-full">
                <!-- Block 1.1: CENTER NAME -->
                <div class="h-60 overflow-hidden relative border border-gray-200 rounded-lg p-4 bg-white">
    <div class="animate-scroll space-y-3">

        <?php 
        $centers = $con->query("SELECT * FROM centers ORDER BY `id` DESC LIMIT 10");
        while($center = $centers->fetch_assoc()){ ?>
            
            <div class="flex items-center bg-white p-3 rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition">
                
                <!-- Left: Center Image (Compact) -->
                <img 
                    src="/uploads/centers/<?php echo htmlspecialchars($center['image']); ?>" 
                    alt="<?php echo htmlspecialchars($center['institute_name']); ?>" 
                    class="w-14 h-14 object-cover rounded-md flex-shrink-0"
                    onerror="this.onerror=null;this.src='https://placehold.co/100x100/e0f2f1/064e3b?text=IMG';"
                >

                <!-- Right: Text -->
                <div class="ml-3">
                    <h2 class="text-sm font-semibold text-gray-800 leading-tight">
                        <?php echo htmlspecialchars($center['institute_name']); ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        <?php echo htmlspecialchars($center['center_type']); ?>
                    </p>
                </div>

            </div>

        <?php } ?>

        <!-- Duplicate for infinite scroll -->
        <?php 
        $centers->data_seek(0);
        while($center = $centers->fetch_assoc()){ ?>
            
            <div class="flex items-center bg-white p-3 rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition">
                
                <img 
                    src="/uploads/centers/<?php echo htmlspecialchars($center['image']); ?>" 
                    alt="<?php echo htmlspecialchars($center['institute_name']); ?>" 
                    class="w-14 h-14 object-cover rounded-md flex-shrink-0"
                >

                <div class="ml-3">
                    <h2 class="text-sm font-semibold text-gray-800 leading-tight">
                        <?php echo htmlspecialchars($center['institute_name']); ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Official Certification Center
                    </p>
                </div>

            </div>

        <?php } ?>

    </div>
</div>

<style>
@keyframes scroll {
    0% { transform: translateY(0); }
    100% { transform: translateY(-50%); } /* Adjust based on content */
}

.animate-scroll {
    animation: scroll 20s linear infinite;
}

.animate-scroll:hover {
    animation-play-state: paused; /* Pause on hover */
}
</style>


                <!-- Block 1.2: QR Code Block -->
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 flex flex-col justify-center items-center flex-grow">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="scan" class="w-5 h-5 mr-2 text-primary"></i>
                        QR CODE
                    </h2>
                    <!-- QR Code placeholder image -->
                    <img src="/format/qr.jpeg" class="rounded-lg border-4 border-primary shadow-md">
                    <!--<img src="https://placehold.co/150x150/1d4ed8/ffffff?text=QR+CODE" alt="QR Code Placeholder" class="rounded-lg border-4 border-primary shadow-md">-->
                    <p class="text-sm text-center text-gray-500 mt-3">Scan for quick access & verification.</p>
                </div>
            </div>

            <!-- COLUMN 2 (Middle): WELCOME (Tall Single Block) -->
            <div class="bg-primary bg-opacity-90 p-8 sm:p-10 rounded-xl shadow-xl overflow-hidden flex flex-col justify-center h-full">
                <h2 class="text-5xl font-extrabold text-white mb-4" style="font-size:1.5rem;">Welcome to Abhinabh Skill Vocational Institution </h2>
                <p class="text-xl text-blue-200"> A center of excellence dedicated to skill development, vocational education, and career-oriented training. Our institution is committed to empowering youth with practical skills, technical knowledge, and professional competence to meet the evolving demands of industry and society.
</p>
                <div class="mt-6">
                    <a href="<?php echo BASE_URL.'?page_id=31'; ?>" class="inline-flex items-center text-white font-medium hover:underline">
                        Know More
                        <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- COLUMN 3: Admission Verification and News & Events (Stacked) -->
            <div class="stack-col flex flex-col h-full">
                <!-- Block 3.1: Admission Verification Block -->
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 flex-grow stack-block">
                    <h2 class="text-2xl font-bold text-gray-800 mb-3 flex items-center border-b pb-2">
                        <i data-lucide="check-circle" class="w-6 h-6 mr-2 text-accent"></i>
                        Admission Verification
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">Verify a student's enrolment status instantly.</p>
                    <form action="/enrollment_verification.php" method="POST">
                        <input type="text" placeholder="Enter Enrollment No." name="enrollment_no" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-accent focus:border-accent mb-4 transition duration-150 shadow-sm">
                        <input type="date" placeholder="Enter DOB" name="dob" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-accent focus:border-accent mb-4 transition duration-150 shadow-sm">
                        <button type="submit" class="w-full bg-accent text-white py-3 rounded-lg font-semibold hover:bg-emerald-600 transition duration-150 shadow-md transform hover:scale-[1.01]">
                            Verify Now
                        </button>
                    </form>
                </div>

                <!-- Block 3.2: NEWS & Events Section -->
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 flex-grow">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i data-lucide="megaphone" class="w-6 h-6 mr-2 text-secondary"></i>
                        NEWS & Events
                    </h2>
                    <div class="h-40 overflow-hidden relative border border-gray-200 rounded-lg p-4 bg-white">
    <div class="animate-scroll space-y-4">
        <?php
        $query = "SELECT * FROM `news` ORDER BY `date` DESC";
        $result = $con->query($query);

        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="flex items-start border-l-4 border-primary pl-3">
                <img src="../uploads/news/<?php echo htmlspecialchars($row['image']); ?>" 
                     alt="News Image" class="w-12 h-12 object-cover rounded mr-3 flex-shrink-0">
                <div>
                    <span class="text-xs text-gray-500"><?php echo htmlspecialchars($row['date']); ?></span>
                    <p class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($row['heading']); ?></p>
                    <p class="text-sm text-gray-700"><?php echo htmlspecialchars($row['description']); ?></p>
                </div>
            </div>
        <?php
        }
        // Duplicate content to create infinite scroll
        $result->data_seek(0); // Reset pointer to start
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="flex items-start border-l-4 border-primary pl-3">
                <img src="../uploads/news/<?php echo htmlspecialchars($row['image']); ?>" 
                     alt="News Image" class="w-12 h-12 object-cover rounded mr-3 flex-shrink-0">
                <div>
                    <span class="text-xs text-gray-500"><?php echo htmlspecialchars($row['date']); ?></span>
                    <p class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($row['heading']); ?></p>
                    <p class="text-sm text-gray-700"><?php echo htmlspecialchars($row['description']); ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<style>
@keyframes scroll {
    0% { transform: translateY(0); }
    100% { transform: translateY(-50%); } /* Adjust -50% depending on content length */
}

.animate-scroll {
    animation: scroll 15s linear infinite;
}

.animate-scroll:hover {
    animation-play-state: paused; /* Pause on hover */
}
</style>

                </div>
            </div>
        </div>

        <!-- 3. GALLERY & Link Section (Full Width) -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                <i data-lucide="image" class="w-6 h-6 mr-2 text-primary"></i>
                GALLERY
            </h2>
            <!-- Image placeholder grid -->
            <div class="mb-8">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <?php
        // Fetch latest gallery images
        $gallery = $con->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 8");
        while($img = $gallery->fetch_assoc()){
        ?>
        <div class="overflow-hidden rounded-lg shadow-md transition duration-300 hover:scale-105">
            <a href="uploads/gallery/<?= htmlspecialchars($img['image']) ?>" target="_blank">
                <img src="uploads/gallery/<?= htmlspecialchars($img['image']) ?>" 
                     alt="<?= htmlspecialchars($img['title'] ?? 'Gallery Image') ?>" 
                     class="w-full h-auto object-cover"
                     onerror="this.onerror=null;this.src='https://placehold.co/200x150/e0f2f1/064e3b?text=Loading...'">
            </a>
        </div>
        <?php } ?>
    </div>

    <!-- View All Link -->
    <div class="text-center">
        <a href="/gallery.php" 
           class="inline-block px-6 py-2 bg-primary text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition duration-300">
           View All Gallery
        </a>
    </div>
</div>


            <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                <i data-lucide="link" class="w-6 h-6 mr-2 text-primary"></i>
                Important Links
            </h3>
            <ul class="space-y-3">
                <li>
                    <a href="#" class="flex items-center text-primary hover:text-blue-700 font-medium transition duration-150">
                        <i data-lucide="external-link" class="w-5 h-5 mr-2"></i>
                        Official Academic Calendar
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center text-primary hover:text-blue-700 font-medium transition duration-150">
                        <i data-lucide="file-text" class="w-5 h-5 mr-2"></i>
                        Admission Policy Handbook
                    </a>
                </li>
            </ul>
        </div>

    </main>
<?php
}
elseif($page_id == 42){
    include 'pages/faculty.php';
}
else{
?>

<?php 
if($page_header != '' && $page_header != 'N/A'){
    echo "<img src='/uploads/pages/$page_header' class='w-full' style='height:300px' />";
}
?>

<div id="all" class="w-full">

    <div id="content" class="max-w-6xl mx-auto mt-5 mb-5 px-4">

        <?php
        define('CONTENT',$content);
        echo $content;

        function arrangePage($type,$key){
            switch($type){
                case 'content':
                    echo '<div class="max-w-6xl mx-auto">';
                    echo '</div>';
                break;
                case $type:
                    if(function_exists($type))
                        $type();
                break;
            }
        }

        $schema = $con->query("SELECT * FROM `web_schema` WHERE `page_id` = '$page_id' ORDER BY `sort` ASC");
        while($s = $schema->fetch_assoc()){
            echo '<main id="main">';
            arrangePage($s['type'],$s['key_id']);
            echo '</main>';
        }

        function get_gallery(){
            global $con;
            echo '<section class="max-w-6xl mx-auto">';

            $cat = $con->query("SELECT * FROM gallery_category ORDER BY seq ASC");

            while($c = $cat->fetch_assoc()){

                echo '<h1 class="my-2 text-[30px] border-b-4 border-[#2a1570] font-bold">'
                        .ucwords($c['category_name']).
                     '</h1>';

                echo '<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">';

                $get = $con->query("SELECT * FROM gallery WHERE category_id = '".$c['id']."' ORDER BY id DESC");
                while($g = $get->fetch_assoc()){
                    echo '
                    <div class="mb-2">
                        <a href="uploads/gallery/'.$g['image'].'" target="_blank">
                            <img class="w-full h-[150px] border border-black object-cover" 
                                 src="uploads/gallery/'.$g['image'].'"
                                 title="'.$g['title'].'">
                        </a>
                    </div>
                    ';
                }

                echo '</div>';
            }

            echo '</section>';
        }

        function get_form(){
            global $con;
        ?>

        <div class="max-w-6xl mx-auto">

            <div class="w-full mb-4"></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <!-- Address Left Column -->
                <div class="md:col-span-3">
                    <div class="bg-white p-5 shadow rounded">
                        <h3 class="text-xl font-semibold mb-2">
                            <i class="fa fa-building-o"></i> Address
                        </h3>

                        <div class="mb-4">
                            <ul class="space-y-2">
                                <li><i class="fa fa-map-marker"></i> <?=getSetting('contact_address');?></li>
                                <li><i class="fa fa-phone"></i> <?=getSetting("contact_mobile");?></li>
                                <li>
                                    <i class="fa fa-envelope"></i>
                                    <a href="mailto:<?=getSetting('contact_email');?>"
                                       class="text-orange-600">
                                        <?=getSetting('contact_email');?>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <?=getSetting('contact_map');?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Right Column -->
                <div class="md:col-span-1">

                    <div class="bg-white shadow rounded">

                        <div class="bg-gray-100 px-4 py-2 border-b">
                            <h3 class="font-semibold text-lg">
                                <i class="fa fa-phone-square"></i> Contact Us
                            </h3>
                        </div>

                        <div class="p-4">
                            <div id="accordion">

                                <?php
                                $get = $con->query("SELECT * FROM student_files WHERE `type` = 'contact_tabs' ");
                                $i = 0;

                                while($m = $get->fetch_assoc()){
                                    echo '
                                    <div class="border-b">
                                        <h4>
                                            <button class="w-full text-left py-2 font-semibold"
                                                onclick="toggleAccordion('.$i.')">
                                                '.ucwords($m['title']).'
                                            </button>
                                        </h4>
                                        <div id="acc'.$i.'" class="hidden p-2">
                                            '.$m['description'].'
                                        </div>
                                    </div>';
                                    $i++;
                                }
                                ?>

                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

        <script>
        function toggleAccordion(id) {
            document.getElementById("acc" + id).classList.toggle("hidden");
        }
        </script>

        <?php } ?>

    </div>
</div>

<?php } ?>

 <script>
    //   $(document).ready(function(){
//     $('.customer-logos').slick({
//         slidesToShow: 6,
//         slidesToScroll: 1,
//         autoplay: true,
//         autoplaySpeed: 1500,
//         arrows: false,
//         dots: false,
//         pauseOnHover: false,
//         responsive: [{
//             breakpoint: 768,
//             settings: {
//                 slidesToShow: 4
//             }
//         }, {
//             breakpoint: 520,
//             settings: {
//                 slidesToShow: 3
//             }
//         }]
//     });
//     $('.owl-carousel').owlCarousel({
//     loop:true,
//     margin:10,
//     responsiveClass:true,
//     responsive:{
//         0:{
//             items:1,
//             nav:true
//         },
//         600:{
//             items:3,
//             nav:false
//         },
//         1000:{
//             items:4,
//               loop:true,
//         }
//     },
//      autoplay:true,
//             autoplayTimeout:3000, // Adjust the time in milliseconds
//             autoplayHoverPause:true
// })
// });

   </script>
   <script>
       $(document).ready(function(){
           $('#ContactForm').submit(function(){
               event.preventDefault();
               var formData = $(this).serialize();
               console.log(formData);
               $.ajax({
                   type:'POST',
                   url:'admin/Ajax.php',
                   data:formData,
                   success:function(response){
                       console.log(response);
                       alert("Your Query submitted Successfully");
                       $('#contactform')[0].reset();
                   },
                error:function(error,b,c){
                    alert('Error submitting form. Please try again.');
                }
               });
           });
       });
   </script>
    <!--< ?require_once 'includes/footer.php';?>-->
    <!-- Certificates Carousel Section -->
<section class="bg-gray-50 py-10 border-t">
    <div class="max-w-7xl mx-auto px-4">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6 flex items-center justify-center">
            <i data-lucide="award" class="w-6 h-6 mr-2 text-primary"></i>
            Our Certifications & Accreditations
        </h2>

        <div 
            x-data="certSlider()" 
            x-init="init()" 
            class="relative overflow-hidden">

            <!-- Slider Track -->
            <div class="flex transition-transform duration-700"
                 :style="`transform: translateX(-${current * 100}%)`">

                <template x-for="(group, index) in groupedSlides" :key="index">
                    <div class="min-w-full grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 items-center">
                        
                        <template x-for="img in group" :key="img">
                            <div class="bg-white p-4 rounded-lg shadow hover:shadow-md transition flex items-center justify-center">
                                <img 
                                    :src="img"
                                    alt="Certificate"
                                    class="max-h-20 object-contain grayscale hover:grayscale-0 transition"
                                    onerror="this.src='https://placehold.co/200x100?text=Certificate';"
                                >
                            </div>
                        </template>

                    </div>
                </template>

            </div>

            <!-- Dots -->
            <div class="flex justify-center mt-6 space-x-2">
                <template x-for="(dot, index) in groupedSlides.length" :key="index">
                    <button 
                        @click="current = index"
                        class="w-3 h-3 rounded-full transition"
                        :class="current === index ? 'bg-primary' : 'bg-gray-300'">
                    </button>
                </template>
            </div>

        </div>
    </div>
</section>
<script>
function certSlider() {
    return {
        current: 0,
        perSlide: 5, // logos per slide (desktop)
        slides: [
            <?php
            $certs = [
                '/uploads/certificates/image1.jpeg',
                '/uploads/certificates/image2.jpeg',
                '/uploads/certificates/image3.jpeg',
                '/uploads/certificates/image4.jpeg',
                '/uploads/certificates/image5.jpeg',
                '/uploads/certificates/image6.jpeg',
                '/uploads/certificates/image7.jpeg',
                '/uploads/certificates/image8.jpeg',
                '/uploads/certificates/image9.jpeg',
                '/uploads/certificates/image10.jpeg',
                '/uploads/certificates/image11.jpeg',
                '/uploads/certificates/image12.jpeg',
                '/uploads/certificates/image13.jpeg',
                '/uploads/certificates/image14.jpeg',
                '/uploads/certificates/image15.jpeg',
                '/uploads/certificates/image16.jpeg',
                '/uploads/certificates/image17.jpeg',
            ];

            echo "'" . implode("','", $certs) . "'";
            ?>
        ],
        groupedSlides: [],

        init() {
            this.groupSlides();
            setInterval(() => {
                this.current = (this.current + 1) % this.groupedSlides.length;
            }, 3000);
        },

        groupSlides() {
            for (let i = 0; i < this.slides.length; i += this.perSlide) {
                this.groupedSlides.push(this.slides.slice(i, i + this.perSlide));
            }
        }
    }
}
</script>
 <?php
  include 'includes/footer.php';
  ?>
  