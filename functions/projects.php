<?php
/*
 * Completed client projects, shown on the home page and on the Projects page.
 * The list is typed into config/projects.php; nothing comes from the admin panel.
 */
function completedProjects(): array
{
    $list = require __DIR__ . '/../config/projects.php';
    $ready = array_values(array_filter($list, static fn (array $p): bool => trim($p['client'] ?? '') !== '' && trim($p['location'] ?? '') !== ''));
    if ($ready) {
        return $ready;
    }
    // Nothing typed in yet: this computer shows the layout with stock photos, a live website shows none.
    if (!localPreviewAllowed()) {
        return [];
    }
    $stock = ['photo-1600210492486-724fe5c67fb0', 'photo-1600607687939-ce8a6c25118c', 'photo-1600566753086-00f18fb6b3ea'];
    foreach ($list as $i => &$project) {
        $project['sample'] = true;
        $project['sample_photo'] = 'https://images.unsplash.com/' . $stock[$i % count($stock)] . '?auto=format&fit=crop&w=1100&q=80';
    }
    unset($project);
    return $list;
}
