<table class="form-table">
    <tbody>
        <tr>
            <?php $post_id = isset($_GET['post']) ? $_GET['post'] : 0; ?>
            <th><label for="facility-address">주소</label></th>
            <td>
                <input type="text" id="facility-address" name="meta[facility-address]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-address', true) : ''); ?>">
            </td>
        </tr>
        <tr>
            <th><label for="facility-tel">대표 번호</label></th>
            <td>
                <input type="text" id="facility-tel" name="meta[facility-tel]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-tel', true) : ''); ?>">
            </td>
        </tr>
        <tr>
            <th><label for="facility-website">웹사이트</label></th>
            <td>
                <input type="text" id="facility-website" name="meta[facility-website]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-website', true) : ''); ?>">
            </td>
        </tr>
        <tr>
            <th><label for="facility-sns">SNS</label></th>
            <td>
                <input type="text" id="facility-sns" name="meta[facility-sns]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-sns', true) : ''); ?>">
            </td>
        </tr>
        <tr>
            <th><label for="facility-email">대표 메일</label></th>
            <td>
                <input type="text" id="facility-email" name="meta[facility-email]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-email', true) : ''); ?>">
            </td>
        </tr>
        <tr>
            <th><label for="facility-business-hours">운영 시간</label></th>
            <td>
                <input type="text" id="facility-business-hours" name="meta[facility-business-hours]" class="regular-text" value="<?php echo esc_attr($post_id ? get_post_meta($post_id, 'facility-business-hours', true) : ''); ?>">
            </td>
        </tr>
    </tbody>
</table>