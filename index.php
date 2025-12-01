<?php get_header();?>
    <section class="cover">
        <img id="cover-illust" src="<?php echo get_template_directory_uri() ?>/img/running-girl.png" alt="">
        <img id="star1" class="star" src="<?php echo get_template_directory_uri() ?>/img/star.svg" alt="">
        <img id="star2" class="star" src="<?php echo get_template_directory_uri() ?>/img/star.svg" alt="">
        <img id="star3" class="star" src="<?php echo get_template_directory_uri() ?>/img/star.svg" alt="">
        <div class="inner">
            <h2 class="cover__headline">
                청소년 기관과 프로그램,<br>
                디디다에서 빠르게 확인하세요.
            </h2>
            <p class="cover__desc">
                학생·학부모·선생님 누구나 쉽게 찾고 참여할 수 있도록 기관별 활동 정보를 빠르게 확인하세요.<br>
                디디다는 <a href="http://cn.pass.or.kr/" target="_blank">충남사회서비스원</a>이 운영합니다
            </p>
            <div class="cover__buttons">
                <a href="<?php home_url(); ?>/introdution/" class="cover__button">
                    디디다 소개
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ffffff" viewBox="0 0 256 256">
                        <path d="M178.83,130.83l-80,80a4,4,0,0,1-5.66-5.66L170.34,128,93.17,50.83a4,4,0,0,1,5.66-5.66l80,80A4,4,0,0,1,178.83,130.83Z"></path>
                    </svg>
                </a>
                <a href="<?php home_url(); ?>/programs/" class="cover__button">
                    프로그램 보기
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                        <path d="M178.83,130.83l-80,80a4,4,0,0,1-5.66-5.66L170.34,128,93.17,50.83a4,4,0,0,1,5.66-5.66l80,80A4,4,0,0,1,178.83,130.83Z"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    <section class="programs">
        <div class="inner">
            <header class="section__header">
                <h2>최신 등록 프로그램</h2>
                <a href="<?php home_url(); ?>/programs/" class="read-more">
                    전체보기
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                        <path d="M208,36H48A12,12,0,0,0,36,48V208a12,12,0,0,0,12,12H208a12,12,0,0,0,12-12V48A12,12,0,0,0,208,36Zm4,172a4,4,0,0,1-4,4H48a4,4,0,0,1-4-4V48a4,4,0,0,1,4-4H208a4,4,0,0,1,4,4Zm-40-80a4,4,0,0,1-4,4H132v36a4,4,0,0,1-8,0V132H88a4,4,0,0,1,0-8h36V88a4,4,0,0,1,8,0v36h36A4,4,0,0,1,172,128Z"></path>
                    </svg>
                </a>
            </header>
            <?php

            $args_programs = [
                'post_type' => 'programs',
                'posts_per_page' => 10,
            ];

            $query_programs = new WP_Query($args_programs);

            ?>

            <ul class="card__list">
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
    <section class="facilities">
        <div class="inner">
            <header class="section__header">
                <h2>시설</h2>
                <a href="<?php home_url(); ?>/facility/" class="read-more">
                    전체보기
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                        <path d="M208,36H48A12,12,0,0,0,36,48V208a12,12,0,0,0,12,12H208a12,12,0,0,0,12-12V48A12,12,0,0,0,208,36Zm4,172a4,4,0,0,1-4,4H48a4,4,0,0,1-4-4V48a4,4,0,0,1,4-4H208a4,4,0,0,1,4,4Zm-40-80a4,4,0,0,1-4,4H132v36a4,4,0,0,1-8,0V132H88a4,4,0,0,1,0-8h36V88a4,4,0,0,1,8,0v36h36A4,4,0,0,1,172,128Z"></path>
                    </svg>
                </a>
            </header>
            <?php

            $args_facility = [
                'post_type' => 'facility',
                'posts_per_page' => 8,
            ];

            $query_facility = new WP_Query($args_facility);

            ?>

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
<?php get_footer();?>