<ul class="course_sub_menu">
    <?php
    wp_nav_menu([
        'theme_location' => 'program_sub_menu',
        'menu_class' => 'custom_sub_menu',
        'container' => false,
    ])
    ?>
    <li>
        <div class="course_sub_menu_item" data-name="course_subject_sub_menu">
            교과학습영역
        </div>
    </li>
    <li>
        <div class="course_sub_menu_item">
            창의적 체험활동
        </div>
    </li>
    <li>
        <div class="course_sub_menu_item">
            학교교과 제도
        </div>
    </li>
    <li>
        <div class="course_sub_menu_item" data-name="">
            비교과활동
        </div>
    </li>
</ul>
<div class="course_sub_menu_modal">
    <h5 class="course_sub_menu_modal_title">구체적인 프로그램 분류를 선택하세요</h5>
    <?php
    wp_nav_menu([
        'theme_location' => 'course_subject_sub_menu',
        'menu_class' => 'course_menu_modal_list',
        'container' => false,
    ])
    ?>
</div>
<div class="course_sub_menu_modal">
    <h5 class="course_sub_menu_modal_title">구체적인 프로그램 분류를 선택하세요</h5>
    <?php
    wp_nav_menu([
        'theme_location' => 'course_creative_sub_menu',
        'menu_class' => 'course_menu_modal_list',
        'container' => false,
    ])
    ?>
</div>
<div class="course_sub_menu_modal">
    <h5 class="course_sub_menu_modal_title">구체적인 프로그램 분류를 선택하세요</h5>
    <?php
    wp_nav_menu([
        'theme_location' => 'course_curriculum_sub_menu',
        'menu_class' => 'course_menu_modal_list',
        'container' => false,
    ])
    ?>
</div>
<div class="course_sub_menu_modal">
    <h5 class="course_sub_menu_modal_title">구체적인 프로그램 분류를 선택하세요</h5>
    <?php
    wp_nav_menu([
        'theme_location' => 'course_extracurricular_sub_menu',
        'menu_class' => 'course_menu_modal_list',
        'container' => false,
    ])
    ?>
</div>