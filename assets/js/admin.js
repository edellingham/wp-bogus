jQuery(document).ready(function($) {
    $('.wp-bogus-btn').on('click', function(e) {
        e.preventDefault();
        
        var $btn = $(this);
        var action = $btn.data('action');
        var $card = $btn.closest('.wp-bogus-card');
        var $status = $card.find('.status-message');
        
        $btn.prop('disabled', true).text('Generating...');
        $status.removeClass('success error').text('');
        
        $.ajax({
            url: wpBogus.ajaxUrl,
            type: 'POST',
            data: {
                action: 'wp_bogus_generate',
                nonce: wpBogus.nonce,
                generation_type: action
            },
            success: function(response) {
                if (response.success) {
                    $status.addClass('success').text(response.data);
                } else {
                    $status.addClass('error').text('Error: ' + response.data);
                }
            },
            error: function() {
                $status.addClass('error').text('Request failed. Please try again.');
            },
            complete: function() {
                $btn.prop('disabled', false).text($btn.data('original-text') || 'Generate Again');
                if (!$btn.data('original-text')) {
                    $btn.data('original-text', $btn.text());
                }
            }
        });
    });
});
