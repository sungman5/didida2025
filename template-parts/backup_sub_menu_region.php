<?php
$region_args = [
    '모두', '계룡', '공주', '금산', '논산', '당진', '보령', '부여', '서산', '서천', '아산', '예산', '천안', '청양', '태안', '홍성'
]
?>

<ul class="sub_menu">
    <?php
    foreach ($region_args as $element) {
        echo '<li class="region"><p>' . $element . '</p></li>';
    }
    ?>
</ul>
