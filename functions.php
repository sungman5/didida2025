<?php

function enqueue_styles()
{
    wp_enqueue_style('didida2025', get_stylesheet_directory_uri() . '/style.css');
    wp_enqueue_style('didida2025_media_query', get_stylesheet_directory_uri() . '/style_media_query.css');
    wp_enqueue_style('Pretendard Variable', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css');
    wp_enqueue_style('Ria Sans', 'https://fastly.jsdelivr.net/gh/projectnoonnu/2410-1@1.0/RiaSans-ExtraBold.woff2');
    wp_enqueue_style('Tossface', 'https://cdn.jsdelivr.net/gh/toss/tossface/dist/tossface.css');
}

add_action('wp_enqueue_scripts', 'enqueue_styles');

function enqueue_scripts()
{
    wp_enqueue_script('main_script', get_template_directory_uri() . '/scripts/scripts.js', [], '1.0.0', [
        'strategy' => 'defer',
    ]);
}

add_action('wp_enqueue_scripts', 'enqueue_scripts');

// theme support
function my_theme_setup()
{
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'my_theme_setup');

// 구텐베르크(블록 에디터) 사용 안 함
add_filter('use_block_editor_for_post', '__return_false');
add_filter('use_block_editor_for_post_type', '__return_false');

/**set taxonomi **/


function register_my_menus()
{
    register_nav_menus(
        array(
            'primary-menu' => '메인메뉴 헤더',
            'type_sub_menu' => '유형별 서브 메뉴',
            'region_menu' => '지역별 서브 메뉴',
            'facility_menu' => '시설 서브 메뉴',
            'subject_menu' => '교과학습영역',
            'creative_menu' => '창의적 체험활동',
            'curriculum_menu' => '학교교과 제도',
            'extracurricular_menu' => '비교과 제도',
        )
    );
}

add_action('init', 'register_my_menus');

function register_facility_post_type()
{
    // 시설 포스트타입 생성
    register_post_type('facility', [
        'has_archive' => false,
        'labels' => [
            'name' => '시설',
            'singular_name' => '시설',
            'menu_name' => '시설',
            'name_admin_bar' => '시설',
            'add_new' => '새 시설 등록',
            'add_new_item' => '새 시설을 등록합니다',
            'new_item' => '새 시설',
            'edit_item' => '시설 수정',
            'view_item' => '시설 보기',
            'all_items' => '모든 시설',
            'search_item' => '시설 검색',
            'parent_item_colon' => '상위 시설:',
            'not_found' => '현재 등록한 시설이 없습니다.',
            'not_found_in_trash' => '현재 휴지통에 시설이 없습니다.',

        ],
        'public' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-bank',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ]);

    // 프로그램 포스트타입 생성
    register_post_type('programs', [
        'has_archive' => false,
        'labels' => [
            'name' => '프로그램',
            'singular_name' => '프로그램',
            'menu_name' => '프로그램',
            'name_admin_bar' => '프로그램',
            'add_new' => '새 프로그램 등록',
            'add_new_item' => '새 프로그램 등록',
            'new_item' => '새 프로그램',
            'edit_item' => '프로그램 수정',
            'view_item' => '프로그램 보기',
            'all_items' => '모든 프로그램',
            'search_item' => '프로그램 검색',
            'parent_item_colon' => '상위 프로그램:',
            'not_found' => '현재 등록된 프로그램이 없습니다.',
            'not_found_in_trash' => '현재 휴지통에 프로그램이 없습니다.'
        ],
        'public' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-editor-table',
        'supports' => array('title', 'editor', 'thumbnail'),
//        'rewrite' => ['slug' => 'program', 'with_front' => false]
        'show_in_rest' => true,
    ]);
}

add_action('init', 'register_facility_post_type');

function custom_taxonomy()
{
    // type taxonomy
    register_taxonomy('type', 'facility', [
        'labels' => [
            'name' => '유형',
            'singular_name' => '유형',
            'search_items' => '유형 검색',
            'all_items' => '모든 유형',
            'parent_item' => '상위 유형',
            'parent_item_colon' => '상위 유형:',
            'edit_item' => '유형 편집',
            'update_item' => '유형 업데이트',
            'add_new_item' => '유형 추가',
            'new_item_name' => '새 유형 이름',
            'menu_name' => '유형',
        ],
        'show_admin_column' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
    ]);

    // region taxonomy
    register_taxonomy('region', ['facility', 'programs'], [
        'labels' => [
            'name' => '지역',
            'singular_name' => '지역',
            'search_items' => '지역 검색',
            'all_items' => '모든 지역',
            'parent_item' => '상위 지역',
            'parent_item_colon' => '상위 지역:',
            'edit_item' => '지역 편집',
            'update_item' => '지역 업데이트',
            'add_new_item' => '지역 추가',
            'new_item_name' => '새 지역 이름',
            'menu_name' => '지역',
        ],
        'show_admin_column' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
    ]);

    // programs taxonomy
    register_taxonomy('target', 'programs', [
        'label' => '대상',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('curriculum', 'programs', [
        'label' => '프로그램 분류',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('course', 'programs', [
        'label' => '관련 교육 과정',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('location', 'programs', [
        'label' => '운영 장소',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('organizer', 'programs', [
        'label' => '주관 기관',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('period', 'programs', [
        'label' => '운영 시기',
        'show_admin_column' => true,
        'hierarchical' => true,
    ]);
}


add_action('init', 'custom_taxonomy');

// Ensure taxonomy is attached even if CPTs register later
add_action('init', function () {
    if (taxonomy_exists('region')) {
        register_taxonomy_for_object_type('region', 'programs');
        register_taxonomy_for_object_type('region', 'facility');
    }
}, 11);

// Unified region search endpoint for programs + facility
add_action('rest_api_init', function () {
    register_rest_route('loc/v1', '/search', [
        'methods'  => 'GET',
        'callback' => function (WP_REST_Request $req) {
            $region_id   = intval($req->get_param('region'));
            $region_slug = sanitize_text_field((string)$req->get_param('region_slug'));

            // Resolve slug -> term_id if only slug provided
            if (!$region_id && $region_slug) {
                $term = get_term_by('slug', $region_slug, 'region');
                if ($term && !is_wp_error($term)) {
                    $region_id = (int)$term->term_id;
                }
            }

            if (!$region_id) {
                return new WP_REST_Response([ 'hits' => [], 'error' => 'missing_region' ], 400);
            }

            $hits = [];
            $cpts = ['programs' => '#프로그램:', 'facility' => '#공간:'];
            foreach ($cpts as $cpt => $tag) {
                $q = new WP_Query([
                    'post_type'      => $cpt,
                    'posts_per_page' => 20,
                    'post_status'    => 'publish',
                    'tax_query'      => [[
                        'taxonomy' => 'region',
                        'field'    => 'term_id',
                        'terms'    => [$region_id],
                    ]],
                    'no_found_rows'  => true,
                ]);

                while ($q->have_posts()) { $q->the_post();
                    $hits[] = [
                        'href'  => get_permalink(),
                        'label' => sprintf('<span style="color:#0a7aff">%s</span> %s', $tag, get_the_title() ?: '(제목 없음)'),
                        'type'  => $cpt,
                    ];
                }
                wp_reset_postdata();
            }

            return [ 'hits' => $hits ];
        },
        'permission_callback' => '__return_true',
    ]);
});


// Facility 저장 시 organizer term 추가/수정
add_action('save_post_facility', function ($post_id) {
    $post = get_post($post_id);
    if ($post->post_status !== 'publish') return;

    wp_insert_term($post->post_title, 'organizer');
}, 10, 1);

// Facility 삭제 시 organizer term 삭제
add_action('before_delete_post', function ($post_id) {
    $post = get_post($post_id);
    if ($post->post_type !== 'facility') return;

    wp_delete_term(term_exists($post->post_title, 'organizer')['term_id'], 'organizer');
});


// organizer term 추가 시 facility 생성
add_action('created_organizer', function ($term_id) {
    $term = get_term($term_id, 'organizer');
    if (get_page_by_title($term->name, OBJECT, 'facility')) return;

    wp_insert_post([
        'post_type' => 'facility',
        'post_title' => $term->name,
        'post_status' => 'publish',
    ]);
}, 10, 1);

// organizer term 삭제 시 facility 삭제
add_action('delete_organizer', function ($term_id) {
    $term = get_term($term_id, 'organizer');
    $post = get_page_by_title($term->name, OBJECT, 'facility');
    if ($post) wp_delete_post($post->ID, true);
}, 10, 1);


// functions.php
add_filter('nav_menu_css_class', function ($classes, $item) {
    // CPT → 해당 목록 "페이지"의 슬러그 매핑
    // 예) /programs/ 페이지가 목록, /program/{post} 가 상세
    // 예) /facilities/ 페이지가 목록, /facility/{post} 가 상세
    $cpt_to_list_page = [
        'programs' => 'programs',   // ← 목록 페이지 slug
        'facility' => 'facility', // ← 목록 페이지 slug
    ];

    foreach ($cpt_to_list_page as $cpt => $list_slug) {
        if (!is_singular($cpt)) continue;

        $list_page = get_page_by_path($list_slug);
        if (!$list_page) continue;

        // 1) 메뉴 항목이 해당 페이지 객체인지로 판별
        $is_target_by_object =
            (($item->object ?? '') === 'page') &&
            (intval($item->object_id ?? 0) === intval($list_page->ID));

        // 2) 커스텀 링크로 넣었을 때 URL 매칭
        $target_url = trailingslashit(get_permalink($list_page->ID));
        $item_url = trailingslashit($item->url ?? '');
        $is_target_by_url = ($item_url === $target_url);

        if ($is_target_by_object || $is_target_by_url) {
            $classes[] = 'current-menu-item';
            $classes[] = 'current-menu-parent';
            $classes[] = 'current-menu-ancestor';
            return array_unique($classes);
        }
    }

    return $classes;
}, 10, 2);


// 프로그램 포스트에 추가정보 기입을 위한 메타박스 생성.
function add_custom_meta_box_programs()
{
    add_meta_box('programs-info', '프로그램 정보', function () {
        include 'metaboxes/programs-info.php';
    }, 'programs');
}

add_action('add_meta_boxes_programs', 'add_custom_meta_box_programs');

// 시설 포스트에 추가정보 기입을 위한 메타박스 생성.
function add_custom_meta_box_facility()
{
    add_meta_box('programs-info', '프로그램 정보', function () {
        include 'metaboxes/facility-info.php';
    }, 'facility');
}

add_action('add_meta_boxes_facility', 'add_custom_meta_box_facility');


// 시설 메타데이터 저장
add_action('save_post_facility', function ($post_id) {
    // Check if the meta data is set and is an array
    if (isset($_POST['meta']) && is_array($_POST['meta'])) {
        foreach ($_POST['meta'] as $k => $v) {
            update_post_meta($post_id, $k, sanitize_text_field($v));
        }
    }
});

// 프로그램 메타데이터 저장
add_action('save_post_programs', function ($post_id) {
    if (isset($_POST['meta']) && is_array($_POST['meta'])) {
        foreach ($_POST['meta'] as $k => $v) {
            update_post_meta($post_id, $k, sanitize_text_field($v));
        }
    }
});