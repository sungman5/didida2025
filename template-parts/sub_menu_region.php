<?php
$region_args = [
    '전체' => 'all_region',
    '천안' => 'chunan',
    '공주' => 'gongju',
    '보령' => 'boryeong',
    '아산' => 'asan',
    '서산' => 'seosan',
    '논산' => 'nonsan',
    '계룡' => 'gyerong',
    '당진' => 'dangjin',
    '금산' => 'geumsan',
    '부여' => 'buyeo',
    '서천' => 'seocheon',
    '청양' => 'cheongyang',
    '홍성' => 'hongseong',
    '예산' => 'yesan',
    '태안' => 'taean',
]
?>

<ul class="sub_menu"><!--    <li class="region_sub_menu_btn checked" data-region="all_region"><p>전체</p></li>-->
    <?php
    foreach ($region_args as $key => $value) {
        echo '<li class="region_sub_menu_btn" data-region="' . $value . '" data-region-kr="' . $key . '"><p>' . $key . '</p></li>';
    }
    ?>
</ul>
