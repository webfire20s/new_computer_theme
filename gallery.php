<?
require_once 'includes/header.php';
?>

<div class="w-full">
    <div class="max-w-7xl mx-auto p-5">
        <h1 class="text_heading text-center">Our <span class="highlight_color">Gallery</span></h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 pt-12">

            <?php
            $cat = $con->query("SELECT * FROM gallery_category order by seq asc");
            while ($c = $cat->fetch_assoc()) {

                $get = $con->query("SELECT * FROM gallery where category_id = '".$c['id']."' order by id desc");
                while ($g = $get->fetch_assoc()) {
            ?>

            <div class="gal-item">
                <div class="box rounded overflow-hidden shadow-md">

                    <a href="#" onclick="openModal('modal<?=$g['id']?>')">
                        <img src="uploads/gallery/<?=$g['image']?>" class="w-full h-auto">
                    </a>

                    <!-- Custom Tailwind Modal -->
                    <div id="modal<?=$g['id']?>" class="fixed inset-0 bg-black bg-opacity-70 hidden flex items-center justify-center z-[99999]">
                        <div class="bg-white rounded shadow-lg max-w-lg w-full relative p-4">

                            <button onclick="closeModal('modal<?=$g['id']?>')" 
                                class="absolute top-2 right-2 text-xl font-bold text-gray-600 hover:text-black">
                                ×
                            </button>

                            <div class="mt-4">
                                <img src="uploads/gallery/<?=$g['image']?>" class="w-full h-auto rounded">
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <?php
                }
            }
            ?>
        </div>

    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>

<?
include 'includes/footer.php';
?>
