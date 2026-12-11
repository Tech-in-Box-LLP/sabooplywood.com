<?php
/*
 * Completed projects, shown on the home page and on the Projects page.
 * This list is typed here by hand. Nothing in it comes from the admin panel.
 *
 * title      What the job was, for example the kind of building or room
 * client     Who it was done for (get their permission before naming them)
 * location   Area and city
 * year       Year it was completed (may be left empty)
 * type       Small label on the photo: Residential, Commercial, Office...
 * materials  What was supplied, for example ['Marine plywood', 'Laminates']
 * photo      A picture of this project, e.g. 'assets/images/projects/office.jpg' (may be left empty)
 *
 * A project appears on the live website only when both client and location are filled in.
 * Until then this computer (localhost) shows empty sample entries. To add a project, copy one block.
 */
return [
    [
        'title'     => '',
        'client'    => '',
        'location'  => '',
        'year'      => '',
        'type'      => 'Residential',
        'materials' => [],
        'photo'     => '',
    ],
    [
        'title'     => '',
        'client'    => '',
        'location'  => '',
        'year'      => '',
        'type'      => 'Commercial',
        'materials' => [],
        'photo'     => '',
    ],
    [
        'title'     => '',
        'client'    => '',
        'location'  => '',
        'year'      => '',
        'type'      => 'Office',
        'materials' => [],
        'photo'     => '',
    ],
];
