<?php

define("databaseConfig", serialize(array(
    'connection' => array(
        'database' => 'db_name',
        'username' => 'db_user',
        'password' => 'db_password',
        'host' => '127.0.0.1',
        'port' => '3306',
        'driver' => 'mysql',
    ),
                )
));

define("uploadPagos", serialize(array('pathUpload' => '/registro/pagos/', 'max_upload_size' => 6144)));

define("diplomaProperties", serialize(
    array(
        'paper' => array(
            'type' => 'Letter',
            'unit' => 'mm',
            'orientation' => 'P',
            'height' => 279,
            'width' => 216,
            ),
        'leyenda' => array(
            'participant_name_font_family' => 'Arial',
            'participant_name_font_size' => 23,
            'participant_name_rows_position' => 11,
            'participant_name_rows_high' => 10,
            'participant_name_aling' => 'C',
            'participant_name_style' => '',
            'participant_name_color' => array('r' => 0,'g' => 0,'b' => 0),
            'event_font_family' => 'Arial',
            'event_font_size' => 15,
            'event_rows_position' => 2,
            'event_rows_high' => 10,
            'event_aling' => 'C',
            'event_style' => '',
            'event_color' => array('r' => 0,'g' => 0,'b' => 0),
            'fecha_font_family' => 'Arial',
            'fecha_font_size' => 10,
            'fecha_rows_position' => 7,
            'fecha_rows_high' => 10,
            'fecha_aling' => 'C',
            'fecha_style' => '',
            'fecha_color' => array('r' => 205,'g' => 164,'b' => 52),
            'folio_font_family' => 'Arial',
            'folio_font_size' => 10,
            'folio_rows_position' => 2,
            'folio_rows_high' => 10,
            'folio_aling' => 'C',
            'folio_style' => '',
            'folio_color' => array('r' => 0,'g' => 0,'b' => 0),
        )
    )
    )
);

?>