jQuery(document).ready(($) => {
    $('.rform-deserve-btn').on('click', () => {
        window.open('https://wordpress.org/support/plugin/romethemeform/reviews/', '_blank');
        if (typeof rformNoticeAjax === 'undefined') {
            return;
        }
        $.ajax({
            type: 'POST',
            url: rformNoticeAjax.ajax_url,
            data: {
                action: 'rform_remove_notice',
                nonce: rformNoticeAjax.nonce
            },
            success: () => {
                $('#rform-notices').remove();
            }
        });
    });
});