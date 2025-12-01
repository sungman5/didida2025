<?php get_header() ?>
<section class="sub_menu_header">
    <div class="inner__menu">
        <?php get_template_part('template-parts/sub_menu_region') ?>
    </div>
</section>
<section class="sub_menu_header">
    <div class="inner__menu">
        <?php get_template_part('template-parts/sub_menu_type') ?>
    </div>
</section>
<section class="facility">
    <div id="toast_dimmed">
        <div id="didida_toast" class="toast" role="status" aria-live="polite" aria-atomic="true">
        </div>
    </div>
    <div class="inner">
        <?php

        $args_facility = [
            'post_type' => 'facility',
            'posts_per_page' => -1,
        ];

        $query_facility = new WP_Query($args_facility);

        ?>
        <div id="facility-result">ddd</div>
        <ul class="card__list card__list--facility">
            <?php if ($query_facility->have_posts()): ?>
                <?php while ($query_facility->have_posts()) : ?>
                    <?php $query_facility->the_post(); ?>
                    <?php get_template_part('template-parts/card_facility') ?>
                <?php endwhile; ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </ul>
    </div>
</section>


<?php get_footer() ?>
