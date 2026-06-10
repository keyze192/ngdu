<?php
$page_title = 'Документы и файлы';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

// Путь к папке с документами (настройте под свою сеть)
$base_path = '//sn-fs-30/'; // UNC путь к вашей сетевой папке

// Текущая директория
$current_path = isset($_GET['path']) ? $_GET['path'] : '';
$full_path = $base_path . $current_path;

// Сканируем папку
$items = [];
if (is_dir($full_path)) {
    $scanned = scandir($full_path);
    foreach ($scanned as $item) {
        if ($item == '.' || $item == '..') continue;
        $item_path = $full_path . '/' . $item;
        $items[] = [
            'name' => $item,
            'is_dir' => is_dir($item_path),
            'size' => is_file($item_path) ? filesize($item_path) : 0,
            'modified' => filemtime($item_path)
        ];
    }
    usort($items, function($a, $b) {
        if ($a['is_dir'] && !$b['is_dir']) return -1;
        if (!$a['is_dir'] && $b['is_dir']) return 1;
        return strcasecmp($a['name'], $b['name']);
    });
}
?>

<div class="files-header">
    <h1>📁 Документы и файлы</h1>
    <p>Навигация по корпоративным папкам</p>
</div>

<!-- Навигация по папкам -->
<div class="files-browser">
    <div class="path-navigation">
        <a href="?path=" class="btn">🏠 Корень</a>
        <?php if ($current_path): ?>
            <?php 
            $parts = explode('/', $current_path);
            $build_path = '';
            foreach ($parts as $part):
                if (empty($part)) continue;
                $build_path .= $part . '/';
                ?>
                / <a href="?path=<?= urlencode(rtrim($build_path, '/')) ?>"><?= htmlspecialchars($part) ?></a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="file-list">
        <table class="table">
            <thead>
                <tr><th>Имя</th><th>Размер</th><th>Изменён</th><th>Действие</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?php if ($item['is_dir']): ?>
                                <a href="?path=<?= urlencode($current_path ? $current_path . '/' . $item['name'] : $item['name']) ?>" class="folder-link">
                                    📁 <?= htmlspecialchars($item['name']) ?>
                                </a>
                            <?php else: ?>
                                <a href="<?= $full_path . '/' . $item['name'] ?>" class="file-link" target="_blank">
                                    📄 <?= htmlspecialchars($item['name']) ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['is_dir'] ? '—' : round($item['size'] / 1024, 1) . ' KB' ?></td>
                        <td><?= date('d.m.Y H:i', $item['modified']) ?></td>
                        <td>
                            <?php if (!$item['is_dir']): ?>
                                <a href="<?= $full_path . '/' . $item['name'] ?>" class="btn-small" download>⬇️ Скачать</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.files-header {
    text-align: center;
    margin-bottom: 2rem;
}

.path-navigation {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow);
}

.folder-link, .file-link {
    text-decoration: none;
    color: var(--color-blue);
    font-weight: 500;
}

.folder-link:hover, .file-link:hover {
    color: var(--color-gold);
}

.btn-small {
    display: inline-block;
    background: var(--color-blue);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.8rem;
}

.btn-small:hover {
    background: var(--color-blue-light);
}
</style>

<?php require_once '../../includes/footer.php'; ?>