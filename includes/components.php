<?php
/** Komponen tampilan yang dipakai berulang. */

require_once __DIR__ . '/functions.php';

/** Badge status jastip dengan icon. */
function status_badge(string $status): string
{
    $icons = [
        'Open' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>',
        'Closed' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'Full' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    ];
    
    $class = ['Open' => 'badge-open', 'Closed' => 'badge-closed', 'Full' => 'badge-full'][$status] ?? 'badge-closed';
    $icon = $icons[$status] ?? '';
    
    return '<span class="badge ' . $class . '">' . $icon . e($status) . '</span>';
}

/** Render satu kartu konser dengan icon. Info lengkap (tanggal, fee, dll.) ada di halaman detail. */
function render_concert_card(array $k): string{
    $isOpen = $k['status_jastip'] === 'Open';

    ob_start();
    $detailUrl = url('konser.php?id=' . (int) $k['id_konser']);
    ?>
    <article class="concert-card" data-konser-id="<?= (int) $k['id_konser'] ?>">
        <a class="card-poster-link" href="<?= $detailUrl ?>" aria-label="Lihat detail konser <?= e($k['nama_artis']) ?>">
            <img class="card-poster" src="<?= url($k['poster_path']) ?>"
                 alt="Poster konser <?= e($k['nama_artis']) ?>" loading="lazy">
        </a>
        <div class="card-body">
            <?= status_badge($k['status_jastip']) ?>
            <h3 class="card-title"><a href="<?= $detailUrl ?>"><?= e($k['nama_artis']) ?></a></h3>

            <?php if ($isOpen): ?>
                <a class="btn btn-primary btn-block" href="<?= e(url('daftar.php?id=' . (int) $k['id_konser'])) ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    Daftar Sekarang
                </a>
            <?php else: ?>
                <span class="btn btn-outline btn-block is-disabled" aria-disabled="true">
                    <?= $k['status_jastip'] === 'Full' ? 'Slot Penuh' : 'Jastip Ditutup' ?>
                </span>
            <?php endif; ?>
        </div>
    </article>
    <?php
    return (string) ob_get_clean();
}
