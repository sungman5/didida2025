<?php
// --- Facility: region/type datasets for filtering ---
// Region slugs
$region_terms = get_the_terms(get_the_ID(), 'region');
$region_slugs = [];
if ($region_terms && !is_wp_error($region_terms)) {
    $region_slugs = array_filter(array_map('sanitize_title', wp_list_pluck($region_terms, 'slug')));
}
$data_region_attr = implode(' ', array_unique($region_slugs));

// Type slugs (facility 유형)
$type_terms = get_the_terms(get_the_ID(), 'type');
$type_slugs = [];
if ($type_terms && !is_wp_error($type_terms)) {
    $type_slugs = array_filter(array_map('sanitize_title', wp_list_pluck($type_terms, 'slug')));
}
$data_type_attr = implode(' ', array_unique($type_slugs));
?>

<li class="card__item"
    data-region="<?php echo esc_attr($data_region_attr);?>"
    data-type="<?php echo esc_attr($data_type_attr); ?>">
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
    <div class="card__tags">
        <?php
        $terms = get_the_terms(get_the_ID(), 'region');
        if ($terms && !is_wp_error($terms)) {
            $names = wp_list_pluck($terms, 'name');
            foreach ($names as $name) {
                echo "<p class='card__tag'>{$name}</p>";
            }
        }
        ?>
        <?php
        $terms = get_the_terms(get_the_ID(), 'type');
        if ($terms && !is_wp_error($terms)) {
            $names = wp_list_pluck($terms, 'name');
            foreach ($names as $name) {
                echo "<p class='card__tag'>{$name}</p>";
            }
        }
        ?>
    </div>
</li>