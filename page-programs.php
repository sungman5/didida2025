<?php get_header() ?>
<section class="sub_menu_header">
    <div class="inner__menu">
        <?php get_template_part('template-parts/sub_menu_region') ?>
    </div>
</section>
<section class="sub_menu_header">
    <div class="inner__menu">
        <?php get_template_part('template-parts/sub_menu_course') ?>
    </div>
</section>
<section class="programs">
    <div class="inner">
        <?php

        $args_programs = [
            'post_type' => 'programs',
            'posts_per_page' => -1,
        ];

        $query_programs = new WP_Query($args_programs);

        ?>
        <div id="program-result"></div>
        <ul class="card__list card__list--facility">
            <?php if ($query_programs->have_posts()): ?>
                <?php while ($query_programs->have_posts()) : ?>
                    <?php $query_programs->the_post(); ?>
                    <?php get_template_part('template-parts/card_program') ?>
                <?php endwhile; ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </ul>
    </div>
</section>
<?php get_footer() ?>
