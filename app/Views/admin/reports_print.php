<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($report['title']) ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #141414; margin: 20px; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .meta { color: #555; margin-bottom: 14px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #141414; color: #fff; font-weight: bold; }
        tr:nth-child(even) td { background: #f9f9f9; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <?php if (empty($isPdf)): ?>
        <div class="no-print" style="margin-bottom:14px;">
            <button onclick="window.print()" style="padding:6px 14px;cursor:pointer;">Cetak Laporan</button>
        </div>
    <?php endif; ?>

    <h1><?= esc($siteSettings['store_name'] ?? 'L\'Essence Royale') ?> — <?= esc($report['title']) ?></h1>
    <div class="meta">
        Periode: <?= esc($report['range']['start_date']) ?> s/d <?= esc($report['range']['end_date']) ?> • Dicetak pada: <?= date('d M Y H:i:s') ?> WIB
    </div>

    <table>
        <thead>
            <tr>
                <?php foreach ($report['headers'] as $h): ?>
                    <th><?= esc($h) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report['rows'])): ?>
                <tr><td colspan="<?= count($report['headers']) ?>" style="text-align:center;">Tidak ada data pada periode ini.</td></tr>
            <?php else: ?>
                <?php foreach ($report['rows'] as $row): ?>
                    <tr>
                        <?php foreach ($row as $cell): ?>
                            <td><?= esc((string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
