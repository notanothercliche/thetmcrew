jQuery(document).ready(function($) {
    let frame;

    $('#dog_gallery_button').on('click', function(e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select Dog Images',
            button: {
                text: 'Use Selected Images'
            },
            multiple: true
        });

        frame.on('select', function() {
            const selection = frame.state().get('selection');
            const ids = [];
            const preview = $('#dog_gallery_preview');

            preview.empty();

            selection.each(function(attachment) {
                attachment = attachment.toJSON();
                ids.push(attachment.id);

                const thumb = attachment.sizes && attachment.sizes.thumbnail
                    ? attachment.sizes.thumbnail.url
                    : attachment.url;

                preview.append(
                    '<img src="' + thumb + '" alt="" style="max-width:100px;height:auto;margin:5px;border:1px solid #ccc;border-radius:4px;">'
                );
            });

            $('#dog_gallery_input').val(ids.join(','));
        });

        frame.open();
    });
});
