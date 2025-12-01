<?php
$data_course = get_the_terms(get_the_ID(), 'course');
$data_result_course = wp_list_pluck($data_course, 'slug');


if (!function_exists('get_region_slug')) {
    function get_region_slug()
    {
        $region_slugs = [];

        $data_name = get_the_terms(get_the_ID(), 'organizer');
        if ($data_name && !is_wp_error($data_name)) {
            $organizer_names = wp_list_pluck($data_name, 'name');

            foreach ($organizer_names as $organizer_name) {
                // Step 2. organizer 이름과 동일한 facility post 찾기
                $facility_query = new WP_Query([
                    'post_type' => 'facility',
                    'title' => $organizer_name,
                    'posts_per_page' => 1,
                    'post_status' => 'publish',
                    'fields' => 'ids'
                ]);

                if ($facility_query->have_posts()) {
                    $facility_id = $facility_query->posts[0];
                    $region_terms = get_the_terms($facility_id, 'region');

                    if ($region_terms && !is_wp_error($region_terms)) {
                        // name 대신 slug를 뽑음
                        $region_slugs = array_merge(
                            $region_slugs,
                            wp_list_pluck($region_terms, 'slug')
                        );
                    }
                }
            }
        }

        // 중복 제거 후 공백으로 연결해서 반환
        $region_slugs = array_unique($region_slugs);
        return implode(' ', $region_slugs);
    }
}

?>

<li class="card__item" data-region="<?php echo get_region_slug() ?>" data-subject="<?php echo $data_result_course[0] ?>">
    <a class="card__thumbnail" href="<?php the_permalink(); ?>">
        <?php
        if (has_post_thumbnail()) {
            the_post_thumbnail();
        } else {
            echo '<div class="thumbnail-null">' . get_the_title() . '</div>';
        }
        ?>
        <h3 class="card__title"><?php the_title(); ?></h3>
    </a>
    <div class="card__facility">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#000000" viewBox="0 0 256 256">
            <path d="M216.49,111.51l-80-80a12,12,0,0,0-17,0l-80,80A12,12,0,0,0,36,120v96a4,4,0,0,0,4,4h64a4,4,0,0,0,4-4V156h40v60a4,4,0,0,0,4,4h64a4,4,0,0,0,4-4V120A12,12,0,0,0,216.49,111.51ZM212,212H156V152a4,4,0,0,0-4-4H104a4,4,0,0,0-4,4v60H44V120a4,4,0,0,1,1.17-2.83l80-80a4,4,0,0,1,5.66,0l80,80A4,4,0,0,1,212,120Z"></path>
        </svg>
        <?php
        $terms = get_the_terms(get_the_ID(), 'organizer');
        if ($terms && !is_wp_error($terms)) {
            $names = wp_list_pluck($terms, 'name');
            foreach ($names as $name) {
                echo "<p> $name</p>";
            }
        }
        ?>
    </div>
    <div class="card__tags">
        <?php
        $terms = get_the_terms(get_the_ID(), 'course');
        if ($terms && !is_wp_error($terms)) {
            $names = wp_list_pluck($terms, 'name');
            foreach ($names as $name) {
                echo "<p class='card__tag'> $name </p>";
            }
        }
        ?>
        <?php
        // Step 1. 현재 프로그램 포스트의 'organizer' 이름 가져오기
        $organizer_terms = get_the_terms(get_the_ID(), 'organizer');

        if ($organizer_terms && !is_wp_error($organizer_terms)) {
            $organizer_names = wp_list_pluck($organizer_terms, 'name');

            foreach ($organizer_names as $organizer_name) {
                // Step 2. organizer 이름과 동일한 facility post 찾기
                $facility_query = new WP_Query([
                    'post_type' => 'facility',
                    'title' => $organizer_name,
                    'posts_per_page' => 1,
                    'post_status' => 'publish',
                    'fields' => 'ids'
                ]);

                if ($facility_query->have_posts()) {
                    $facility_id = $facility_query->posts[0];

                    // Step 3. 해당 facility region 택소노미 출력
                    $region_terms = get_the_terms($facility_id, 'region');

                    if ($region_terms && !is_wp_error($region_terms)) {
                        $region_names = wp_list_pluck($region_terms, 'name');
                        foreach ($region_names as $region) {
                            echo "<p class='card__tag'>$region</p>";
                        }
                    }
                }
                wp_reset_postdata();
            }
        }
        ?>
    </div>
</li>