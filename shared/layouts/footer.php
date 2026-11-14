<?php
$current_year = date('Y');
?>
<footer class="bg-white border-t mt-12">
    <div class="container mx-auto px-6 py-6">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center mb-4 md:mb-0">
                <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="UGF" class="h-8 w-auto mr-3" onerror="this.style.display='none'">
                <div>
                    <p class="text-sm font-semibold text-gray-700"><?php echo SITE_NAME; ?></p>
                    <p class="text-xs text-gray-500">Empowering communities through education</p>
                </div>
            </div>
            <div class="text-center md:text-right">
                <p class="text-gray-500 text-sm">&copy; <?php echo $current_year; ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p class="text-gray-400 text-xs mt-1">Built with <i class="fas fa-heart text-pink-500"></i> for United Girls Foundation</p>
            </div>
        </div>
    </div>
</footer>

<script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>
</body>
</html>