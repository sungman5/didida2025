<footer class="site-footer">
    <?php get_template_part('template-parts/float_btns') ?>
    <?php get_template_part('template-parts/modal_search') ?>
    <div class="inner">
        <div class="footer__container">
            <div class="footer__desc">
                <p>
                    디디다는 제7차 청소년정책기본계획에 따라 도내 우수한 청소년활동 관련 정보를 상시 제공하도록 한 온라인 사이트로 ‘자신의 발을 올려놓고 서다’라는 우리말의 의미를 가지고 있으며
                    청소년들이 경험하고 자립할 수 있는 활동들을 알아 볼(디딜) 수 있는 곳을 함축하고 있습니다.
                </p>
                <div class="outlinks">
                    <a href="" class="outlinks-item">
                        <img src="<?php echo get_template_directory_uri() ?>/img/cn_kr_logo.svg" alt="">
                    </a>
                    <a href="" class="outlinks-item">
                        <img src="<?php echo get_template_directory_uri() ?>/img/sso-white.svg" alt="">
                    </a>
                    <a href="" class="outlinks-item">
                        <img src="<?php echo get_template_directory_uri() ?>/img/ico_logo.png" alt="">
                    </a>
                </div>
                <p class="copyright">©<?php echo date('Y') ?> 충남사회서비스원. All rights reserved.</p>
            </div>
            <?php wp_nav_menu(
                [
                    'theme_location' => 'primary-menu',
                    'menu_class' => 'primary-menu'
                ]
            ) ?>
        </div>
    </div>
</footer>
</main>
</body>
<?php wp_footer(); ?>
</html>