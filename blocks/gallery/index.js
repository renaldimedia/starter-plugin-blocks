var registerBlockType = wp.blocks.registerBlockType;
var el = wp.element.createElement;
var Fragment = wp.element.Fragment; // Untuk membungkus elemen Sidebar & Canvas

// Komponen UI Gutenberg
var InspectorControls = wp.blockEditor.InspectorControls;
var PanelBody = wp.components.PanelBody;
var TextControl = wp.components.TextControl;

registerBlockType( 'fk/gallery', {
    title: 'FK Gallery',
    category: 'fkesehatan',
    icon: 'format-gallery',
    
    attributes: {
        title: { type: 'string', default: 'Galeri Foto' },
        perPage: { type: 'integer', default: 12 },
    },
    
    edit: function ( props ) {
        var attributes = props.attributes;
        var setAttributes = props.setAttributes;

        // 1. KONTROL SIDEBAR (Muncull di sebelah kanan)
        var sidebarControls = el( InspectorControls, null,
            el( PanelBody, { title: 'Pengaturan Galeri', initialOpen: true },
                // Input Judul
                el( TextControl, {
                    label: 'Judul Galeri',
                    value: attributes.title,
                    onChange: function( val ) { setAttributes( { title: val } ); }
                }),
                
                // Tambahan: Input jumlah foto
                el( TextControl, {
                    label: 'Jumlah Foto (Per Page)',
                    type: 'number',
                    value: attributes.perPage,
                    onChange: function( val ) { 
                        // Pastikan di-convert ke integer
                        setAttributes( { perPage: parseInt(val, 10) } ); 
                    }
                })
            )
        );

        // 2. TAMPILAN CANVAS (Muncul di tengah editor)
        var blockCanvas = el( 'div', { className: props.className, style: { padding: '20px', border: '2px dashed #ccc', backgroundColor: '#f9f9f9', textAlign: 'center' } },
            el( 'h3', { style: { marginTop: 0 } }, '\uD83D\uDDBC\uFE0F FK Gallery (Preview)' ),
            el( 'p', null, 'Judul: ', el('strong', null, attributes.title) ),
            el( 'p', null, 'Menampilkan maksimal ', el('strong', null, attributes.perPage), ' foto.' ),
            el( 'p', { style: { fontSize: '12px', color: '#666', fontStyle: 'italic' } }, 'Silakan ubah pengaturan di sidebar sebelah kanan \u2192' )
        );

        // Kembalikan keduanya dibungkus dalam Fragment
        return el( Fragment, null, sidebarControls, blockCanvas );
    },
    
    save: function () {
        return null;
    }
});