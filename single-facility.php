<?php get_header() ?>
    <div class="inner">
        <div class="facility-single">
            <aside>
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail();
                } else {
                    echo '<div class="thumbnail-null">' . get_the_title() . '</div>';
                }
                ?>
                <h2><?php echo get_the_title() ?></h2>
                <div class="facility-info">
                    <div class="facility-info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M128,68a36,36,0,1,0,36,36A36,36,0,0,0,128,68Zm0,64a28,28,0,1,1,28-28A28,28,0,0,1,128,132Zm0-112a84.09,84.09,0,0,0-84,84c0,30.42,14.17,62.79,41,93.62a250,250,0,0,0,40.73,37.66,4,4,0,0,0,4.58,0A250,250,0,0,0,171,197.62c26.81-30.83,41-63.2,41-93.62A84.09,84.09,0,0,0,128,20Zm37.1,172.23A254.62,254.62,0,0,1,128,227a254.62,254.62,0,0,1-37.1-34.81C73.15,171.8,52,139.9,52,104a76,76,0,0,1,152,0C204,139.9,182.85,171.8,165.1,192.23Z"></path>
                        </svg>
                        <p><?php echo get_post_meta(get_the_ID(), 'facility-address', true) ?></p>
                    </div>
                    <div class="facility-info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M220.78,162.13,173.56,141A12,12,0,0,0,162.18,142a3.37,3.37,0,0,0-.38.28L137,163.42a3.93,3.93,0,0,1-3.7.21c-16.24-7.84-33.05-24.52-40.89-40.57a3.9,3.9,0,0,1,.18-3.69l21.2-25.21c.1-.12.19-.25.28-.38a12,12,0,0,0,1-11.36L93.9,35.28a12,12,0,0,0-12.48-7.19A52.25,52.25,0,0,0,36,80c0,77.2,62.8,140,140,140a52.25,52.25,0,0,0,51.91-45.42A12,12,0,0,0,220.78,162.13ZM220,173.58A44.23,44.23,0,0,1,176,212C103.22,212,44,152.78,44,80A44.23,44.23,0,0,1,82.42,36a3.87,3.87,0,0,1,.48,0,4,4,0,0,1,3.67,2.49l21.11,47.14a4,4,0,0,1-.23,3.6l-21.19,25.2c-.1.13-.2.25-.29.39a12,12,0,0,0-.78,11.75c8.69,17.79,26.61,35.58,44.6,44.27a12,12,0,0,0,11.79-.87l.37-.28,24.83-21.12a3.93,3.93,0,0,1,3.57-.27l47.21,21.16A4,4,0,0,1,220,173.58Z"></path>
                        </svg>
                        <p><?php echo get_post_meta(get_the_ID(), 'facility-tel', true) ?></p>
                    </div>
                    <div class="facility-info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M224,52H32a4,4,0,0,0-4,4V192a12,12,0,0,0,12,12H216a12,12,0,0,0,12-12V56A4,4,0,0,0,224,52Zm-96,86.57L42.28,60H213.72ZM104.63,128,36,190.91V65.09Zm5.92,5.43L125.3,147a4,4,0,0,0,5.4,0l14.75-13.52L213.72,196H42.28ZM151.37,128,220,65.09V190.91Z"></path>
                        </svg>
                        <p>
                            <?php
                            $email = get_post_meta(get_the_ID(), 'facility-email', true);

                            if (!empty($email)) {
                                echo '<p>' . $email . '</p>';
                            } else {
                                echo '<p>&#45;</p>';
                            }
                            ?>
                        </p>
                    </div>
                    <div class="facility-info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M216,44H40A12,12,0,0,0,28,56V200a12,12,0,0,0,12,12H216a12,12,0,0,0,12-12V56A12,12,0,0,0,216,44ZM40,52H216a4,4,0,0,1,4,4V92H36V56A4,4,0,0,1,40,52ZM216,204H40a4,4,0,0,1-4-4V100H220V200A4,4,0,0,1,216,204Z"></path>
                        </svg>
                        <?php
                        $website = get_post_meta(get_the_ID(), 'facility-website', true);

                        if (!empty($website)) {
                            echo '<a href="' . esc_url($website) . '" target="_blank">웹사이트 바로가기</a>';
                        } else {
                            echo '<p>-</p>';
                        }
                        ?>
                    </div>
                    <div class="facility-info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M128,92a36,36,0,1,0,36,36A36,36,0,0,0,128,92Zm0,64a28,28,0,1,1,28-28A28,28,0,0,1,128,156Zm76-28a75.74,75.74,0,0,1-19.35,50.67,4,4,0,0,1-6-5.34,67.92,67.92,0,0,0,0-90.66,4,4,0,0,1,6-5.34A75.74,75.74,0,0,1,204,128ZM65.34,101.53a67.92,67.92,0,0,0,12,71.8,4,4,0,0,1-6,5.34,75.93,75.93,0,0,1,0-101.34,4,4,0,1,1,6,5.34A68,68,0,0,0,65.34,101.53ZM244,128a115.68,115.68,0,0,1-33.14,81.18,4,4,0,0,1-5.72-5.6,107.89,107.89,0,0,0,0-151.16,4,4,0,0,1,5.72-5.6A115.68,115.68,0,0,1,244,128ZM50.86,203.58a4,4,0,0,1-5.72,5.6,115.91,115.91,0,0,1,0-162.36,4,4,0,1,1,5.72,5.6,107.89,107.89,0,0,0,0,151.16Z"></path>
                        </svg>
                        <?php
                        $social = get_post_meta(get_the_ID(), 'facility-sns', true);

                        if (!empty($social)) {
                            echo '<a href="' . esc_url($social) . '" target="_blank">소셜미디어 바로가기</a>';
                        } else {
                            echo '<p>-</p>';
                        }
                        ?>
                    </div>
                </div>
            </aside>
            <div class="facility-programs">
                <header class="facility-programs-header">
                    <h2>이 기관의 운영 프로그램</h2>
                    <div class="facility-program-search">
                        <input id="facility-program-search-input" type="text" placeholder="프로그램을 찾아보세요" autocomplete="off" />
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M226.83,221.17l-52.7-52.7a84.1,84.1,0,1,0-5.66,5.66l52.7,52.7a4,4,0,0,0,5.66-5.66ZM36,112a76,76,0,1,1,76,76A76.08,76.08,0,0,1,36,112Z"></path>
                        </svg>
                    </div>
                </header>
                <ul class="facility-programs-list">
                    <?php
                    $organizer = get_the_title();
                    $facility_single_info = [
                        'post_type' => 'programs',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'tax_query' => [
                            [
                                'taxonomy' => 'organizer',
                                'field' => 'name',
                                'terms' => $organizer
                            ]
                        ]
                    ];
                    ?>

                    <?php $query = new WP_Query($facility_single_info); ?>

                    <?php if ($query->have_posts()): ?>
                        <?php while ($query->have_posts()): $query->the_post(); ?>
                            <li class="facility-program-item">
                                <a href="<?php the_permalink(); ?>">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail();
                                    } else {
                                        echo '<div class="thumbnail-null">' . get_the_title() . '</div>';
                                    }
                                    ?>
                                    <h3><?php the_title(); ?></h3>
                                    <p><?php the_content(); ?></p>
                                </a>
                            </li>
                        <?php endwhile;
                        wp_reset_postdata();
                    else:
                        echo '<li class="facility-program-null"><span class="tossface">😭</span>이런, 운영 중인 프로그램이 없습니다.</li>';
                    endif;
                    ?>

                </ul>
            </div>
        </div>
    </div>
<?php get_footer(); ?>