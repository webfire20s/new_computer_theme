<?php
    include 'includes/header.php';
?>
<section class="courses-listing py-10">
  <h1 class="text_heading text-center">Institute  <span class="highlight_color">Course</span></h1>

  <div class="max-w-7xl mx-auto px-4 pt-5">

    <div class="courses-table w-full">

      <!-- Header -->
      <div class="courses-table-header bg-blue-600 flex flex-col md:flex-row justify-between items-center p-4 rounded">

        <div class="left">
          <ul class="flex space-x-3 mb-0 text-white">
            <li>Institute Courses</li>
          </ul>
        </div>

        <div class="right mt-4 md:mt-0">

          <form method="post" action="" class="w-full">
            <div class="form-group border border-white rounded">
              <select 
                class="w-full bg-transparent text-white p-2 focus:outline-none" 
                name="category" id="category" required
              >
                  <option class="text-black">Select Course Categary</option>
                  <?php
                      $get = $con->query("SELECT * FROM site_courses ");
                      while ($row = $get->fetch_assoc()) {
                          echo '<option class="text-black" value="'.$row['id'].'">'.$row['title'].'</option>';
                      }
                  ?>
              </select>
            </div>
          </form>

        </div>
      </div>

      <!-- Table -->
      <div class="courses-table-body mt-6 overflow-x-auto">

        <table class="min-w-full border border-gray-300">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-4 py-2 border">SL. No</th>
              <th class="px-4 py-2 border">Course Code</th>
              <th class="px-4 py-2 border">Course Name</th>
              <th class="px-4 py-2 border">Short Name</th>
              <th class="px-4 py-2 border">Eligibility</th>
              <th class="px-4 py-2 border">Duration</th>
            </tr>
          </thead>

          <tbody>
            <?php
              $get = $con->query("SELECT * FROM courses");
              $i = 1;
              while ($g = $get->fetch_assoc()) {
                  $course = $con->query("SELECT * FROM site_courses WHERE id = '" . $g['categary'] . "'")->fetch_assoc();

                  echo '
                      <tr data-category="' . $course['id'] . '" class="border">
                          <td class="px-4 py-2 border">'.$i++.'</td>
                          <td class="px-4 py-2 border">' . $g['course_code'] . '</td>
                          <td class="px-4 py-2 border">' . ucwords($g['course_name']) . '</td>
                          <td class="px-4 py-2 border">' . $g['short_name'] . '</td>
                          <td class="px-4 py-2 border">'.$course['eligibility'].'</td>
                          <td class="px-4 py-2 border">' . $g['duration'] . '</td>
                      </tr>
                  ';
              }
            ?>
          </tbody>

        </table>

      </div>

    </div>
  </div>
</section>

<?php
    include 'includes/footer.php';
?>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        $('#category').change(function () {
            var selectedCategory = $(this).val();
            $('.courses-table-body tr').hide();
            $('.courses-table-body tr[data-category="' + selectedCategory + '"]').show();
        });
    });
</script>
