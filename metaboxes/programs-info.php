<table class="form-table">
    <tbody>
        <tr>
            <th><label for="programs-capacity">수용인원</label></th>
            <td>
                <input type="text" id="programs-capacity" name="meta[programs-capacity]" class="regular-text" value="<?= get_post_meta(get_the_ID(), 'programs-capacity', true) ?>">
            </td>
        </tr>
        <tr>
            <th><label for="programs-time">운영회기</label></th>
            <td>
                <input type="text" id="programs-time" name="meta[programs-time]" class="regular-text" value="<?= get_post_meta(get_the_ID(), 'programs-time', true) ?>">
            </td>
        </tr>
        <tr>
            <th><label for="programs-price">참가비용</label></th>
            <td>
                <input type="text" id="programs-price" name="meta[programs-price]" class="regular-text" value="<?= get_post_meta(get_the_ID(), 'programs-price', true) ?>">
            </td>
        </tr>
        <tr>
            <th><label for="programs-contact">문의</label></th>
            <td>
                <input type="text" id="programs-contact" name="meta[programs-contact]" class="regular-text" value="<?= get_post_meta(get_the_ID(), 'programs-contact', true) ?>">
            </td>
        </tr>
        <tr>
            <th><label for="programs-apply">신청링크</label></th>
            <td>
                <input type="text" id="programs-apply" name="meta[programs-apply]" class="regular-text" value="<?= get_post_meta(get_the_ID(), 'programs-apply', true) ?>">
            </td>
        </tr>
    </tbody>
</table>