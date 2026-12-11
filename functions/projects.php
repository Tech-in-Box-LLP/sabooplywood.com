<?php
/*
 * Application ideas shown on the home page and on the Projects page.
 * Each idea links to the range that fits it best. Photos are free Unsplash images (see assets/images/CREDITS.md).
 */
function projectIdeas(): array
{
    $img = static fn (string $id): string => 'https://images.unsplash.com/' . $id . '?auto=format&fit=crop&w=1000&q=85';

    return [
        [
            'title' => 'Interior fit-outs',
            'text' => 'Plywood and veneer for wall details, partitions and built-in interior elements.',
            'image' => $img('photo-1600210492486-724fe5c67fb0'),
            'alt' => 'Interior space with wood and built-in details',
            'link' => 'category-group.php?slug=veneer',
            'materials' => ['Plywood', 'Veneer'],
        ],
        [
            'title' => 'Furniture & joinery',
            'text' => 'Compare sheet sizes and thicknesses for furniture and custom joinery.',
            'image' => $img('photo-1600607687939-ce8a6c25118c'),
            'alt' => 'Furniture and joinery in a modern home',
            'link' => 'category-group.php?slug=plywood-products',
            'materials' => ['Plywood', 'Hardware'],
        ],
        [
            'title' => 'Cabinetry & storage',
            'text' => 'Boards and laminate finishes for cabinets, shelving and storage units.',
            'image' => $img('photo-1600566753086-00f18fb6b3ea'),
            'alt' => 'Cabinets and storage in a finished interior',
            'link' => 'category-group.php?slug=laminates',
            'materials' => ['Laminates', 'Plywood'],
        ],
        [
            'title' => 'Wardrobes & closets',
            'text' => 'Pick the board and finish for sliding or hinged wardrobes and closets.',
            'image' => $img('photo-1558997519-83ea9252edf8'),
            'alt' => 'Wooden wardrobe in a bedroom',
            'link' => 'category-group.php?slug=plywood-products',
            'materials' => ['Plywood', 'Laminates'],
        ],
        [
            'title' => 'Modular kitchens',
            'text' => 'Boards, laminates and fittings for kitchen carcasses, shutters and drawers.',
            'image' => $img('photo-1556911220-bff31c812dba'),
            'alt' => 'Modular kitchen with white cabinets',
            'link' => 'category-group.php?slug=other-products',
            'materials' => ['MDF', 'Hardware'],
        ],
        [
            'title' => 'Bathrooms & vanities',
            'text' => 'Moisture-resistant boards for vanity units and bathroom storage.',
            'image' => $img('photo-1620626011761-996317b8d101'),
            'alt' => 'Bright bathroom with a vanity unit',
            'link' => 'category.php?slug=marine-plywood',
            'materials' => ['Marine plywood'],
        ],
    ];
}
