<?php
/**
 * Plugin Name: FK Custom Blocks Starter
 * Description: Skeleton Gutenberg blocks tanpa build tool. 1 Folder = 1 Block (Auto-register).
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

add_action( 'init', 'fk_auto_register_blocks' );

function fk_auto_register_blocks() {
    $blocks_dir = __DIR__ . '/blocks';

    // Cek apakah folder blocks ada
    if ( ! is_dir( $blocks_dir ) ) {
        return;
    }

    // Ambil semua folder di dalam direktori 'blocks/'
    $block_folders = glob( $blocks_dir . '/*' , GLOB_ONLYDIR );

    foreach ( $block_folders as $folder ) {
        // Nama folder akan menjadi slug block. 
        // Contoh: folder 'gallery' -> block name: 'fk/gallery'
        $block_slug = basename( $folder ); 
        $block_name = 'fk/' . $block_slug;
        $args       = [];

        // 1. Auto-Register Editor Script (index.js)
        if ( file_exists( $folder . '/index.js' ) ) {
            $script_handle = "fk-block-{$block_slug}-editor";
            wp_register_script(
                $script_handle,
                plugins_url( "blocks/{$block_slug}/index.js", __FILE__ ),
                [
                    'wp-blocks',
                    'wp-element',
                    'wp-editor',
                    'wp-block-editor',
                    'wp-components'
                ], // Inject dependencies wajib Gutenberg otomatis
                filemtime( $folder . '/index.js' ) // Bust cache saat diedit
            );
            $args['editor_script'] = $script_handle;
        }

        // 2. Auto-Register Editor Style (editor.css) - Opsional
        if ( file_exists( $folder . '/editor.css' ) ) {
            $style_handle = "fk-block-{$block_slug}-editor-style";
            wp_register_style(
                $style_handle,
                plugins_url( "blocks/{$block_slug}/editor.css", __FILE__ ),
                [],
                filemtime( $folder . '/editor.css' )
            );
            $args['editor_style'] = $style_handle;
        }

        // 3. Auto-Mapping Render Callback (render.php) untuk Dynamic Blocks
        if ( file_exists( $folder . '/render.php' ) ) {
            $args['render_callback'] = function( $attributes, $content ) use ( $folder ) {
                ob_start();
                // Variabel $attributes dan $content akan tersedia otomatis di dalam render.php
                include $folder . '/render.php';
                return ob_get_clean();
            };
        }

        // 4. Load Attributes dari config.php
        if ( file_exists( $folder . '/config.php' ) ) {
            $config = include $folder . '/config.php';
            if ( is_array( $config ) ) {
                $args = array_merge( $args, $config );
            }
        }

        // Register ke sistem WordPress!
        register_block_type( $block_name, $args );
    }
}