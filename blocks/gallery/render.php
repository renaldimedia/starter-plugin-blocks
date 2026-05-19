<?php
// $attributes otomatis di-passing oleh closure di fk-blocks.php
$title = isset( $attributes['title'] ) ? $attributes['title'] : '';
?>
<div class="fk-gallery-wrapper">
    <?php if ( $title ) : ?>
        <h2 class="gallery-title"><?php echo esc_html( $title ); ?></h2>
    <?php endif; ?>
    
    <p>Menampilkan maksimal <?php echo esc_html( $attributes['perPage'] ); ?> foto.</p>
    
    <!-- Lakukan WP_Query / loop galeri di sini menggunakan $attributes['kategoriLock'] -->
</div>