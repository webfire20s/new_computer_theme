<?php include 'includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    
    <h1 class="text-3xl font-bold text-center">
        Contact <span class="text-blue-600">Us</span>
    </h1>
    <div class="text-center max-w-3xl mx-auto mt-6">
    <p class="text-lg text-gray-700 leading-relaxed">
        Thank you for visiting our website. If you have any questions or comments, a quality representative is ready and available to assist you.
    </p>
    <p class="text-blue-600 font-semibold mt-2">
        Please complete the form below or call us. — <span class="text-red-600 italic">Discover the Value!</span>
    </p>
</div>

    <!-- Contact Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-10">

        <!-- Address -->
        <div class="bg-gray-100 p-6 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-3">Address</h3>
            <p class="text-gray-700 flex">
                <i class="fa fa-home mr-2"></i>
                <span><b>Head Office :</b> K 11 Old Gobind Pura Krishna Nagar Este Delhi -110051</span>
            </p>
            <p class="text-gray-700 flex">
                <i class="fa fa-home mr-2"></i>
                <span><b>Corporate Office :</b> Abhinabh Skill Training Academy Jalalpur Chauraha Jalalpur Firozabad Uttar Pradesh – 283203</span><br>
            </p>
            <p class="text-gray-700 flex">
                <i class="fa fa-home mr-2"></i>
                <span><b>Corporate Office II :</b> ASVI Computer Institute Garhi Bhakti Line Par Tundla Firozabad Uttar Pradesh-283204</span><br>
            </p>
        </div>

        <!-- Mobile -->
        <div class="bg-gray-100 p-6 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-3">Mobile No.</h3>
            <p class="text-gray-700 flex items-center mb-1">
                <i class="fa fa-mobile-phone mr-2"></i> 
                +91-9557519219
            </p>
            <p class="text-gray-700 flex items-center mb-1">
                <i class="fa fa-mobile-phone mr-2"></i> 
                +91-9258445476
            </p>
            <p class="text-gray-700 flex items-center mb-1">
                <i class="fa fa-mobile-phone mr-2"></i> 
                +91-9997369909
            </p>
            <p class="text-gray-700 flex items-center mb-1">
                <i class="fa fa-mobile-phone mr-2"></i> 
                +91-9520705418
            </p>
        </div>

        <!-- Email -->
        <div class="bg-gray-100 p-6 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-3">Email</h3>
            <p class="text-gray-700 flex">
                <i class="fa fa-globe mr-2"></i>
                abhinabhinstitution@gmail.com
            </p>
            <p class="text-gray-700 flex">
                <i class="fa fa-globe mr-2"></i>
                asdminstitution@gmail.com
            </p>
        </div>

    </div>

    <!-- Map + Form Section -->
    <section class="py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Google Map -->
            <div>
                <iframe 
                    class="w-full h-[450px] rounded-xl shadow"
                    frameborder="0"
                    scrolling="no"
                src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3553.555195189194!2d78.4611550754441!3d27.044217976569!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjfCsDAyJzM5LjIiTiA3OMKwMjcnNDkuNCJF!5e0!3m2!1sen!2sin!4v1767438067998!5m2!1sen!2sin"> 
                </iframe>
            </div>

            <!-- Enquiry Form -->
            <div>
                <h3 class="text-2xl font-semibold mb-5">Enquiry Form</h3>

                <div class="bg-gray-100 p-6 rounded-xl shadow">
                    <form action="" method="post" id="contactform" class="space-y-4">
                        <input type="hidden" name="status" value="contact_us">

                        <input 
                            placeholder="Enter Name"
                            name="name"
                            id="enquiry_name"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required
                        >

                        <div class="grid grid-cols-2 gap-4">
                            <input 
                                type="text"
                                name="mobile"
                                placeholder="Enter Contact..."
                                class="border border-gray-300 rounded px-3 py-2"
                                maxlength="10"
                                required
                            >
                            
                            <input 
                                type="email"
                                name="email"
                                placeholder="Enter Email"
                                class="border border-gray-300 rounded px-3 py-2"
                                required
                            >
                        </div>

                        <textarea 
                            rows="6"
                            name="message"
                            placeholder="Enter Query..."
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required
                        ></textarea>

                        <button type="submit" class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700">
                            Submit
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </section>

</div>

<?php include 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
$(document).ready(function() {
    $('#contactform').submit(function(event) {
        event.preventDefault();

        $.ajax({
            type: 'POST',
            url: 'admin/Ajax.php',
            data: $(this).serialize(),
            success: function(response) {
                alert("Your Query Submitted Successfully");
                $('#contactform')[0].reset();
            },
            error: function() {
                alert('Error submitting form. Please try again.');
            }
        });
    });
});
</script>
