<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php bloginfo('name'); ?></title>
    <?php
    // ===== 디디다 청소년 자원맵 메타 변수 =====
    $site_name = '디디다 | 청소년 자원맵';
    $is_singular = is_singular();
    $title = $is_singular ? wp_strip_all_tags(get_the_title()) : '디디다 – 충남 청소년 자원맵';
    $desc = $is_singular
        ? wp_strip_all_tags(get_the_excerpt() ?: get_bloginfo('description'))
        : '충남 시·군·구 청소년 수련시설과 프로그램을 한눈에 찾는 디디다 청소년 자원맵. 수련관·문화의집·수련원·야영장·유스호스텔 정보를 제공합니다.';
    $url = $is_singular ? get_permalink() : home_url('/');
    $image = $is_singular && has_post_thumbnail()
        ? get_the_post_thumbnail_url(null, 'large')
        : get_template_directory_uri() . '/img/og-didida-map.jpg'; // 기본 OG 이미지 준비 권장
    ?>
    <!-- 기본 SEO -->
    <meta name="description" content="<?php echo esc_attr($desc); ?>">
    <meta name="keywords" content="디디다, 청소년 자원맵, 충남, 청소년 수련관, 문화의집, 수련원, 야영장, 유스호스텔, 청소년 프로그램, 공간, 시설">
    <meta name="author" content="디디다 운영팀">
    <link rel="canonical" href="<?php echo esc_url($url); ?>">
    <meta name="robots" content="index,follow">

    <!-- Open Graph -->
    <meta property="og:locale" content="ko_KR">
    <meta property="og:type" content="<?php echo $is_singular ? 'article' : 'website'; ?>">
    <meta property="og:site_name" content="디디다 청소년 자원맵">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($desc); ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <meta property="og:image:alt" content="디디다 청소년 자원맵 미리보기">
    <!-- (카카오/네이버 등 국내 서비스도 og:* 사용) -->

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($desc); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($image); ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/img/apple-touch-icon.png">

    <!-- 구조화 데이터(JSON-LD): WebSite + SearchAction -->
    <script type="application/ld+json">
<?php echo wp_json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => '디디다 청소년 자원맵',
            'url' => home_url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => home_url('/?s={search_term_string}'),
                'query-input' => 'required name=search_term_string'
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>


    </script>
    <?php wp_head(); ?>
</head>
<body>
<main>
    <section class="header-section">
        <header class="site-header">
            <a href="<?php echo home_url() ?>" class="logo">
                <img id="logo-web" src="<?php echo get_template_directory_uri() ?>/img/didida-logo.svg" alt="">
                <img id="logo-mobile" src="<?php echo get_template_directory_uri() ?>/img/didida-logo-mobile.svg"
                     alt="">
            </a>
            <div class="primary-menu-group">
                <?php wp_nav_menu(
                    [
                        'theme_location' => 'primary-menu',
                        'menu_class' => 'primary-menu'
                    ]
                ) ?>
                <div id="search" title="검색" role="button" tabindex="0" aria-label="사이트 검색 열기">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                        <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                    </svg>
                </div>
            </div>
            <a id="cn-logo" href="http://cn.pass.or.kr/" target="_blank" class="logo">
                <img src="<?php echo get_template_directory_uri() ?>/img/sso.svg" alt="충남사회서비스원 로고">
            </a>
        </header>
    </section>