<?php
/* Photographs that must be credited (Wikimedia Commons, Creative Commons licences). Shown on image-credits.php. */
$by = ['CC BY 3.0' => 'https://creativecommons.org/licenses/by/3.0/', 'CC BY-SA 3.0' => 'https://creativecommons.org/licenses/by-sa/3.0/', 'CC BY-SA 4.0' => 'https://creativecommons.org/licenses/by-sa/4.0/', 'CC0' => 'https://creativecommons.org/publicdomain/zero/1.0/', 'Public domain' => 'https://creativecommons.org/publicdomain/mark/1.0/'];
$row = fn ($subject, $file, $author, $licence) => ['subject' => $subject, 'title' => str_replace('_', ' ', $file), 'author' => $author,
    'licence' => $licence, 'licence_url' => $by[$licence], 'source' => 'https://commons.wikimedia.org/wiki/File:'.rawurlencode($file)];
return [
    $row('Plywood', 'Birch_plywood.jpg', 'Bystander', 'CC BY-SA 3.0'),
    $row('Plywood', 'Spruce_plywood.JPG', 'Bystander', 'CC BY-SA 3.0'),
    $row('Plywood', 'Plywood.jpg', 'Rotor DB (English Wikipedia)', 'CC BY-SA 3.0'),
    $row('Block board', 'Tischlerplatte_2009.jpg', 'Elke Wetzig (elya)', 'CC BY-SA 3.0'),
    $row('Block board', 'Ahorn_Stabsperrholz_2009.jpg', 'Elke Wetzig (elya)', 'CC BY-SA 3.0'),
    $row('MDF board', 'MDF_Sample.jpg', 'Vaderluck (English Wikipedia)', 'CC BY-SA 3.0'),
    $row('Particle board', 'Particleboard.jpg', 'Rotor DB (English Wikipedia)', 'CC BY-SA 3.0'),
    $row('Laminate', 'HPL-Platten_in_verschiedenen_Uni_Dekoren.jpg', 'Bauzuschnitt.de', 'CC BY-SA 4.0'),
    $row('Veneer sheets', 'Feuilles_de_placage.jpg', 'Neri.jp', 'CC BY-SA 3.0'),
    $row('Finger joint', 'Keilzinkenprofile_2.jpg', 'Dirk Bartens', 'CC BY 3.0'),
    $row('Cabinet hinge', 'Topfscharnier_03_(fcm).jpg', 'Frank C. Müller', 'CC BY-SA 4.0'),
    $row('Joint board', 'Finger_joint_20180321.jpg', 'Santeri Viinamäki', 'CC BY-SA 4.0'),
    $row('Joint board', 'Mikrowczep_04.jpg', 'Jckowal', 'CC BY-SA 3.0'),
    $row('Fibre cement planks', 'Fiber_cement_siding.jpg', 'Wikideas1', 'CC0'),
    $row('Skirting', 'Cokolik_01.jpg', 'Filarek02', 'CC0'),
    $row('False ceiling', 'False_ceiling.jpg', 'Suhail sartaj ahmed shaikh', 'CC0'),
    $row('Wall finish', 'Dry_wall.jpg', 'MrBeastRapper', 'CC BY-SA 4.0'),
    $row('Drywall', 'Drywall_and_tools.jpg', 'Timothyjosephwood', 'CC BY-SA 4.0'),
    $row('Wall framing', 'Metal_Wall_Framing_(8938258).jpg', 'U.S. Navy NMCB-3, Petty Officer 3rd Class Matthew Noles', 'Public domain'),
];
