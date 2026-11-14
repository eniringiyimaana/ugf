<nav class="flex mb-4" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="<?php echo BASE_URL; ?>dashboard.php" class="text-gray-700 hover:text-pink-600">
                <i class="fas fa-home mr-1"></i> Home
            </a>
        </li>
        <?php foreach ($breadcrumbs ?? [] as $crumb): ?>
        <li>
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2 text-sm"></i>
                <?php if (isset($crumb['url'])): ?>
                <a href="<?php echo $crumb['url']; ?>" class="text-gray-700 hover:text-pink-600">
                    <?php echo $crumb['label']; ?>
                </a>
                <?php else: ?>
                <span class="text-gray-500"><?php echo $crumb['label']; ?></span>
                <?php endif; ?>
            </div>
        </li>
        <?php endforeach; ?>
    </ol>
</nav>