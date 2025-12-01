<?php get_header(); ?>
<div class="inner">
    <div class="programs-single">
        <header class="programs__single__header">
            <h2><?php echo get_the_title(); ?></h2>
            <?php the_content(); ?>
        </header>
        <div class="programs__single__body">
            <?php
            if (has_post_thumbnail()) {
                the_post_thumbnail();
            } else {
                echo '<div class="thumbnail-null">' . get_the_title() . '</div>';
            }
            ?>
            <div class="programs__info">
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M216.71,102,199.4,72a24,24,0,0,0-43.57,4.52L134.74,40a24,24,0,0,0-43.69,4.9A24,24,0,0,0,51.61,72l5.31,9.19a24,24,0,0,0-25.71,35.47l40,69.32a83.4,83.4,0,0,0,51,39.14,84.45,84.45,0,0,0,21.88,2.9,84,84,0,0,0,72.6-126Zm.67,61.67A76,76,0,0,1,78.16,182l-40-69.32a16,16,0,0,1,27.71-16L85.09,130A4,4,0,0,0,92,126L58.54,68A16,16,0,1,1,86.25,52l31.17,54a4,4,0,1,0,6.93-4L100.1,60a16,16,0,0,1,27.72-16l35,60.63a44,44,0,0,0-7.28,57.61,4,4,0,1,0,6.62-4.49,36,36,0,0,1,8.22-49,4,4,0,0,0,1.07-5.2L164.76,92a16,16,0,1,1,27.71-16l17.31,30A75.52,75.52,0,0,1,217.38,163.65ZM188.12,32.74A4,4,0,0,1,193,29.9,55.65,55.65,0,0,1,227.11,56l.33.58A4,4,0,0,1,226,62a4,4,0,0,1-5.47-1.46l-.33-.57A47.62,47.62,0,0,0,191,37.63,4,4,0,0,1,188.12,32.74ZM77.75,234.48A4,4,0,0,1,74.61,236a4,4,0,0,1-2.47-.86A115.55,115.55,0,0,1,43.53,202a4,4,0,1,1,6.92-4,107.72,107.72,0,0,0,26.64,30.86A4,4,0,0,1,77.75,234.48Z"></path>
                        </svg>
                        소개
                    </div>
                    <div class="programs__detail__body">
                        <?php the_content(); ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M216.49,111.51l-80-80a12,12,0,0,0-17,0l-80,80A12,12,0,0,0,36,120v96a4,4,0,0,0,4,4H216a4,4,0,0,0,4-4V120A12,12,0,0,0,216.49,111.51ZM212,212H44V120a4,4,0,0,1,1.17-2.83l80-80a4,4,0,0,1,5.66,0l80,80A4,4,0,0,1,212,120Z"></path>
                        </svg>
                        주관기관
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        $org_terms = get_the_terms(get_the_ID(), 'organizer');
                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                            $org_names = wp_list_pluck($org_terms, 'name');
                            echo esc_html(implode(', ', $org_names));
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M208,36H180V24a4,4,0,0,0-8,0V36H84V24a4,4,0,0,0-8,0V36H48A12,12,0,0,0,36,48V208a12,12,0,0,0,12,12H208a12,12,0,0,0,12-12V48A12,12,0,0,0,208,36ZM48,44H76V56a4,4,0,0,0,8,0V44h88V56a4,4,0,0,0,8,0V44h28a4,4,0,0,1,4,4V84H44V48A4,4,0,0,1,48,44ZM208,212H48a4,4,0,0,1-4-4V92H212V208A4,4,0,0,1,208,212Z"></path>
                        </svg>
                        운영시기
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        $org_terms = get_the_terms(get_the_ID(), 'period');
                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                            $org_names = wp_list_pluck($org_terms, 'name');
                            echo esc_html(implode(', ', $org_names));
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M132,80v45.74l38.06,22.83a4,4,0,0,1-4.12,6.86l-40-24A4,4,0,0,1,124,128V80a4,4,0,0,1,8,0Zm92-20a4,4,0,0,0-4,4V92.85C211.33,82.46,203,73,193.05,63a92,92,0,1,0-1.9,132,4,4,0,0,0-5.5-5.82,84,84,0,1,1,1.73-120.5C197.7,79,206.39,89,215.53,100H184a4,4,0,0,0,0,8h40a4,4,0,0,0,4-4V64A4,4,0,0,0,224,60Z"></path>
                        </svg>
                        운영회기
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        if (!empty(get_post_meta(get_the_ID(), 'programs-time', true))) {
                            echo get_post_meta(get_the_ID(), 'programs-time', true);
                        } else {
                            echo '-';
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M237,147.44a4,4,0,0,1-5.48-1.4c-8.33-14-20.93-22-34.56-22a4,4,0,0,1-1.2-.2,36.76,36.76,0,0,1-3.8.2,4,4,0,0,1,0-8,28,28,0,1,0-27.12-35,4,4,0,0,1-7.75-2,36,36,0,1,1,54,39.48c10.81,3.85,20.51,12,27.31,23.48A4,4,0,0,1,237,147.44ZM187.46,214a4,4,0,0,1-1.46,5.46,3.93,3.93,0,0,1-2,.54,4,4,0,0,1-3.46-2,61,61,0,0,0-105.08,0,4,4,0,0,1-6.92-4,68.35,68.35,0,0,1,39.19-31,44,44,0,1,1,40.54,0A68.35,68.35,0,0,1,187.46,214ZM128,180a36,36,0,1,0-36-36A36,36,0,0,0,128,180ZM64,116A28,28,0,1,1,91.12,81a4,4,0,0,0,7.75-2A36,36,0,1,0,45.3,118.75,63.55,63.55,0,0,0,12.8,141.6a4,4,0,0,0,6.4,4.8A55.55,55.55,0,0,1,64,124a4,4,0,0,0,0-8Z"></path>
                        </svg>
                        수용인원
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        if (!empty(get_post_meta(get_the_ID(), 'programs-capacity', true))) {
                            echo get_post_meta(get_the_ID(), 'programs-capacity', true);
                        } else {
                            echo '-';
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M240,132H211.94l23.77-58.49a4,4,0,1,0-7.42-3l-25,61.51H156.69l-25-61.51a4,4,0,0,0-7.42,0L99.31,132H52.69l-25-61.51a4,4,0,0,0-7.42,3L44.06,132H16a4,4,0,0,0,0,8H47.31l25,61.51a4,4,0,0,0,7.42,0l25-61.51h46.62l25,61.51a4,4,0,0,0,7.42,0l25-61.51H240a4,4,0,0,0,0-8ZM76,189.37,55.94,140H96.06ZM107.94,132,128,82.63,148.06,132ZM180,189.37,159.94,140h40.12Z"></path>
                        </svg>
                        참가비용
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        if (!empty(get_post_meta(get_the_ID(), 'programs-price', true))) {
                            echo get_post_meta(get_the_ID(), 'programs-price', true);
                        } else {
                            echo '-';
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M232,124H219.91A92.13,92.13,0,0,0,132,36.09V24a4,4,0,0,0-8,0V36.09A92.13,92.13,0,0,0,36.09,124H24a4,4,0,0,0,0,8H36.09A92.13,92.13,0,0,0,124,219.91V232a4,4,0,0,0,8,0V219.91A92.13,92.13,0,0,0,219.91,132H232a4,4,0,0,0,0-8ZM132,211.9V200a4,4,0,0,0-8,0v11.9A84.11,84.11,0,0,1,44.1,132H56a4,4,0,0,0,0-8H44.1A84.11,84.11,0,0,1,124,44.1V56a4,4,0,0,0,8,0V44.1A84.11,84.11,0,0,1,211.9,124H200a4,4,0,0,0,0,8h11.9A84.11,84.11,0,0,1,132,211.9ZM128,92a36,36,0,1,0,36,36A36,36,0,0,0,128,92Zm0,64a28,28,0,1,1,28-28A28,28,0,0,1,128,156Z"></path>
                        </svg>
                        대상
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        $org_terms = get_the_terms(get_the_ID(), 'target');
                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                            $org_names = wp_list_pluck($org_terms, 'name');
                            echo esc_html(implode(', ', $org_names));
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M200,172a28,28,0,0,0-27.71,24H72a36,36,0,0,1,0-72h96a36,36,0,0,0,0-72H72a4,4,0,0,0,0,8h96a28,28,0,0,1,0,56H72a44,44,0,0,0,0,88H172.29A28,28,0,1,0,200,172Zm0,48a20,20,0,1,1,20-20A20,20,0,0,1,200,220Z"></path>
                        </svg>
                        관련교육과정
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        $org_terms = get_the_terms(get_the_ID(), 'course');
                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                            $org_names = wp_list_pluck($org_terms, 'name');
                            echo esc_html(implode(', ', $org_names));
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M124,99.77V176a4,4,0,0,0,8,0V99.77a36,36,0,1,0-8,0ZM128,36a28,28,0,1,1-28,28A28,28,0,0,1,128,36ZM236,176c0,12.46-11.73,23.83-33,32-20.09,7.73-46.72,12-75,12s-54.89-4.25-75-12c-21.29-8.19-33-19.56-33-32,0-18.55,25.81-34.22,67.37-40.88A4,4,0,1,1,88.63,143C52.93,148.74,28,162.3,28,176c0,17.39,40.18,36,100,36s100-18.61,100-36c0-13.7-24.93-27.26-60.63-33a4,4,0,1,1,1.26-7.89C210.19,141.78,236,157.45,236,176Z"></path>
                        </svg>
                        운영장소
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        $org_terms = get_the_terms(get_the_ID(), 'location');
                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                            $org_names = wp_list_pluck($org_terms, 'name');
                            echo esc_html(implode(', ', $org_names));
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__detail">
                    <div class="programs__detail__name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#000000"
                             viewBox="0 0 256 256">
                            <path d="M136,180a8,8,0,1,1-8-8A8,8,0,0,1,136,180ZM128,76c-19.85,0-36,14.36-36,32v4a4,4,0,0,0,8,0v-4c0-13.23,12.56-24,28-24s28,10.77,28,24-12.56,24-28,24a4,4,0,0,0-4,4v8a4,4,0,0,0,8,0v-4.2c18-1.77,32-15.36,32-31.8C164,90.36,147.85,76,128,76Zm100,52A100,100,0,1,1,128,28,100.11,100.11,0,0,1,228,128Zm-8,0a92,92,0,1,0-92,92A92.1,92.1,0,0,0,220,128Z"></path>
                        </svg>
                        문의
                    </div>
                    <div class="programs__detail__body">
                        <?php
                        if (!empty(get_post_meta(get_the_ID(), 'programs-contact', true))) {
                            echo get_post_meta(get_the_ID(), 'programs-contact', true);
                        } else {
                            echo '-';
                        }
                        ?>
                    </div>
                </div>
                <div class="programs__info__buttons">
                    <a id="back-to-list"
                       href="<?php echo esc_url( get_post_type_archive_link('programs') ); ?>"
                       data-back-fallback="<?php echo esc_url( get_post_type_archive_link('programs') ); ?>"
                       >
                        <p style="margin:0;color:#333;">목록으로</p>
                    </a>
                    <?php $apply_link = get_post_meta( get_the_ID(), 'programs-apply', true ); ?>
                    <a
                            href="<?php echo $apply_link ? esc_url($apply_link) : '#'; ?>"
                            target="_blank"
                        <?php echo $apply_link ? 'rel="noopener noreferrer"' : ''; ?>
                            aria-disabled="<?php echo $apply_link ? 'false' : 'true'; ?>"
                            tabindex="<?php echo $apply_link ? '0' : '-1'; ?>"
                            style="<?php echo $apply_link
                                ? 'display:flex;align-items:center;justify-content:center;padding:1.6rem 3.2rem;border-radius:.4rem;border:1px solid #0a7aff;background-color:#0a7aff;gap:1rem;'
                                : 'display:flex;align-items:center;justify-content:center;padding:1.6rem 3.2rem;border-radius:.4rem;border:1px solid #d1d1d1;background-color:#f1f1f1;gap:1rem;pointer-events:none;cursor:not-allowed;'
                            ?>">
                        <p style="margin:0;<?php echo $apply_link ? 'color:#fff;' : 'color:#a1a1a1;'; ?>">
                            <?php echo $apply_link ? '신청하러가기' : '문의 필요'; ?>
                        </p>
                    </a>
                </div>
            </div>
        </div>
        <div class="another__programs">
            <header class="another__programs__header">
                같은 기관의 다른 프로그램
            </header>
            <?php
            // 현재 글의 organizer(주관기관) 용어 ID들을 가져온다
            $organizer_ids = wp_get_post_terms(get_the_ID(), 'organizer', ['fields' => 'ids']);

            if (!is_wp_error($organizer_ids) && !empty($organizer_ids)) :
                // 같은 organizer를 공유하는 programs CPT 모두 조회(현재 글 제외)
                $related_q = new WP_Query([
                    'post_type' => 'programs',
                    'posts_per_page' => -1, // 모두 출력
                    'post__not_in' => [get_the_ID()],
                    'tax_query' => [
                        [
                            'taxonomy' => 'organizer',
                            'field' => 'term_id',
                            'terms' => $organizer_ids,
                            'include_children' => false,
                            'operator' => 'IN',
                        ],
                    ],
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'no_found_rows' => true, // 성능 최적화(페이지네이션 안함)
                ]);

                if ($related_q->have_posts()) : ?>
                    <ul class="another__programs__list">
                        <?php while ($related_q->have_posts()) : $related_q->the_post(); ?>
                            <li class="another__programs__item">
                                <a class="another__programs__link" href="<?php echo esc_url(get_permalink()); ?>">
                                    <div class="another__programs__thumb">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium'); ?>
                                        <?php else : ?>
                                            <div class="thumbnail-null"><?php echo esc_html(get_the_title()); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="another__programs__meta">
                                        <h3 class="another__programs__title"><?php echo esc_html(get_the_title()); ?></h3>
                                        <?php
                                        // 주관기관 이름 표시
                                        $org_terms = get_the_terms(get_the_ID(), 'organizer');
                                        if (!is_wp_error($org_terms) && !empty($org_terms)) {
                                            $org_names = wp_list_pluck($org_terms, 'name');
                                            echo '<p class="another__programs__org">' . esc_html(implode(', ', $org_names)) . '</p>';
                                        }
                                        ?>
                                    </div>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p class="another__programs__empty">같은 기관의 다른 프로그램이 없습니다.</p>
                <?php endif; ?>
            <?php else : ?>
                <p class="another__programs__empty">주관기관 정보가 없어 관련 프로그램을 찾을 수 없습니다.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>
