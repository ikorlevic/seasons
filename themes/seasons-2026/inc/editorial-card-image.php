<?php
/**
 * Optional Media Library image for editorial listing cards.
 */

function seasons_editorial_card_image($post_id) {
    $image_id = absint(get_post_meta($post_id, '_listing_image_id', true));
    $attributes = array('loading' => 'lazy', 'alt' => '');

    if ($image_id && wp_attachment_is_image($image_id)) {
        $image = wp_get_attachment_image($image_id, 'medium_large', false, $attributes);
        if ($image) {
            return $image;
        }
    }

    return get_the_post_thumbnail($post_id, 'medium_large', $attributes);
}

function seasons_add_editorial_card_image_box() {
    add_meta_box(
        'seasons-editorial-card-image',
        __('Editorial card image', 'seasons'),
        'seasons_render_editorial_card_image_box',
        'post',
        'side'
    );
}
add_action('add_meta_boxes_post', 'seasons_add_editorial_card_image_box');

function seasons_render_editorial_card_image_box($post) {
    $image_id = absint(get_post_meta($post->ID, '_listing_image_id', true));
    $preview = wp_attachment_is_image($image_id)
        ? wp_get_attachment_image($image_id, 'medium', false, array('alt' => ''))
        : '';
    wp_nonce_field('seasons_save_card_image', 'seasons_card_image_nonce');
    ?>
    <div class="seasons-card-image-control">
        <p><?php esc_html_e('Choose an optional image for editorial listings. The featured image is used when this field is empty.', 'seasons'); ?></p>
        <input type="hidden" name="seasons_card_image_id" value="<?php echo esc_attr($preview ? $image_id : 0); ?>">
        <div class="seasons-card-image-preview" style="max-width:100%; overflow:hidden"><?php echo $preview; ?></div>
        <p>
            <button type="button" class="button seasons-card-image-select"><?php esc_html_e('Choose image', 'seasons'); ?></button>
            <button type="button" class="button-link seasons-card-image-remove" <?php if (!$preview) { echo 'hidden'; } ?>><?php esc_html_e('Remove image', 'seasons'); ?></button>
        </p>
    </div>
    <?php
}

function seasons_enqueue_editorial_card_image($hook) {
    $screen = get_current_screen();
    if (!in_array($hook, array('post.php', 'post-new.php'), true) || !$screen || 'post' !== $screen->post_type) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'seasons-editorial-card-image',
        get_template_directory_uri() . '/js/editorial-card-image.js',
        array('media-editor'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('admin_enqueue_scripts', 'seasons_enqueue_editorial_card_image');

function seasons_save_editorial_card_image($post_id) {
    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    if (!isset($_POST['seasons_card_image_nonce'], $_POST['seasons_card_image_id'])
        || !is_string($_POST['seasons_card_image_nonce'])
        || !is_string($_POST['seasons_card_image_id'])
        || !wp_verify_nonce(wp_unslash($_POST['seasons_card_image_nonce']), 'seasons_save_card_image')) {
        return;
    }

    $value = wp_unslash($_POST['seasons_card_image_id']);
    if ('0' === $value) {
        delete_post_meta($post_id, '_listing_image_id');
        return;
    }

    if (ctype_digit($value) && wp_attachment_is_image((int) $value)) {
        update_post_meta($post_id, '_listing_image_id', (int) $value);
    }
}
add_action('save_post_post', 'seasons_save_editorial_card_image');
