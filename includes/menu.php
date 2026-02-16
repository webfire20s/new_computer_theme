<?php 

$menuSequence = [
    'home',
    'about us',
    'course',
    'franchise',
    'student zone',
    'online exam',
    'download',
    'gallery',
    'courses',
    'contact query'
];

$MENU = [];

/*
|--------------------------------------------------------------------------
| 1. PAGES (his_page) – auto detect dropdown
|--------------------------------------------------------------------------
*/
$pages = $con->query("SELECT * FROM his_page WHERE status = 1 ORDER BY id ASC");

while ($p = $pages->fetch_assoc()) {

    if ($p['id'] == 13) continue;

    // Check if page belongs to any menu
    $sub = $con->query("
        SELECT menu.id, menu.name
        FROM set_menu 
        JOIN menu ON menu.id = set_menu.menu_id
        WHERE set_menu.page_id = '".$p['id']."'
        LIMIT 1
    ");

    // Normal link
    if (!$sub->num_rows) {

        $MENU[] = [
            'label'   => ucwords($p['page_name']),
            'link'    => ($p['default_page'] == 1)
                            ? '/'
                            : (empty($p['link']) ? BASE_URL.'?page_id='.$p['id'] : $p['link']),
            'target'  => $p['redirect'] ? '_blank' : '',
            'children'=> []
        ];

    }
}

/*
|--------------------------------------------------------------------------
| 2. DROPDOWN MENUS FROM menu + set_menu
|--------------------------------------------------------------------------
*/
$menus = $con->query("SELECT * FROM menu");

while ($m = $menus->fetch_assoc()) {

    $children = [];

    $pages = $con->query("
        SELECT his_page.*, his_page.id AS _id
        FROM his_page
        JOIN set_menu ON set_menu.page_id = his_page.id
        WHERE set_menu.menu_id = '".$m['id']."'
    ");

    while ($p = $pages->fetch_assoc()) {
        $children[] = [
            'label'  => ucwords($p['page_name']),
            'link'   => empty($p['link']) ? BASE_URL.'?page_id='.$p['_id'] : $p['link'],
            'target' => $p['redirect'] ? '_blank' : '',
        ];
    }

    $MENU[] = [
        'label'    => ucwords($m['name']),
        'link'     => 'javascript:void(0);',
        'target'   => '',
        'children' => $children
    ];
}

/*
|--------------------------------------------------------------------------
| 3. CUSTOM MENUS (Franchise / Student Zone)
|--------------------------------------------------------------------------
*/
$studentExtra = isset($_SESSION['student'])
    ? [
        ['label'=>'Pdf Download','link'=>'student_files.php?_type=pdf'],
        ['label'=>'Video Download','link'=>'student_files.php?_type=video'],
        ['label'=>'Student Notifications','link'=>'student_messages.php'],
        ['label'=>'My Exam','link'=>'my-course.php'],
        ['label'=>'Logout','link'=>'student_logout.php'],
      ]
    : [
        ['label'=>'Student Login','link'=>'student_login.php'],
      ];

$MENU[] = [
    'label'  => 'Franchise',
    'link'   => 'javascript:void(0);',
    'target'=> '',
    'children' => [
        ['label'=>'Get Franchise','link'=>'/?page_id=38'],
        ['label'=>'Apply For Franchise','link'=>'franchisee_form.php'],
        ['label'=>'Franchise Verification','link'=>'franchise_verify.php'],
        ['label'=>'Study Center List','link'=>'list_center.php'],
        ['label'=>'Center Login','link'=>'center_login.php'],
    ]
];

$MENU[] = [
    'label'  => 'Student Zone',
    'link'   => 'javascript:void(0);',
    'target'=> '',
    'children' => array_merge([
        ['label'=>'Registration Process','link'=>'/?page_id=39'],
        ['label'=>'Online Admission','link'=>'student_form.php'],
        ['label'=>'Enrollment Verification','link'=>'enrollment_verification.php'],
        ['label'=>'Examination Process','link'=>'/?page_id=40'],
        ['label'=>'Admit Card','link'=>'get_admit_card.php'],
        ['label'=>'Certificate Verification','link'=>'get_certificate.php'],
        ['label'=>'Winner Certificate','link'=>'get_winner_certificate.php'],
    ], $studentExtra)
];

/*
|--------------------------------------------------------------------------
| 4. STATIC LINKS
|--------------------------------------------------------------------------
*/
$MENU[] = [
    'label'    => 'Courses',
    'link'     => 'course.php',
    'target'   => '',
    'children' => []
];

$MENU[] = [
    'label'    => 'Contact Query',
    'link'     => BASE_URL.'contact_us.php',
    'target'   => '',
    'children' => []
];

function normalizeLabel($label)
{
    return trim(strtolower(preg_replace('/\s+us$/', '', $label)));
}
usort($MENU, function ($a, $b) use ($menuSequence) {

    $aLabel = normalizeLabel($a['label']);
    $bLabel = normalizeLabel($b['label']);

    $aPos = array_search($aLabel, $menuSequence);
    $bPos = array_search($bLabel, $menuSequence);

    // If both found in sequence
    if ($aPos !== false && $bPos !== false) {
        return $aPos <=> $bPos;
    }

    // If only one found, it comes first
    if ($aPos !== false) return -1;
    if ($bPos !== false) return 1;

    // If neither found, fallback A–Z
    return strcasecmp($a['label'], $b['label']);
});

