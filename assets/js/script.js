jQuery(document).ready(function($) {
    let popup = $('<div id="wp-dict-popup"></div>').appendTo('body');

    $(document).on('dblclick', function(e) {
        let selectedText = window.getSelection().toString().trim();

        if (selectedText.length > 0) {
            $.ajax({
                url: wpDict.restUrl,
                method: 'GET',
                data: { word: selectedText },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-WP-Nonce', wpDict.nonce);
                },
                success: function(response) {
                    popup.html('<strong>' + response.word + '</strong><br>' + response.definition);
                    popup.css({ top: e.pageY + 10, left: e.pageX + 10 }).fadeIn();
                }
            });
        }
    });

    $(document).on('click', function() {
        popup.fadeOut();
    });
});
