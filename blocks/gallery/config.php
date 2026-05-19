<?php
return [
    'attributes' => [
        'title'        => [ 'type' => 'string',  'default' => 'Galeri Foto' ],
        'subtitle'     => [ 'type' => 'string',  'default' => 'Dokumentasi kegiatan Fakultas Kesehatan UNSIL' ],
        'kategoriLock' => [ 'type' => 'string',  'default' => '' ],
        'groupLock'    => [ 'type' => 'string',  'default' => '' ],
        'perPage'      => [ 'type' => 'integer', 'default' => 12 ],
        'showFilter'   => [ 'type' => 'boolean', 'default' => true ],
    ]
];