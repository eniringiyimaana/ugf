<?php
$alert = getAlert();
if ($alert):
?>
<div class="fixed top-20 right-4 z-50 animate-slide-in">
    <div class="rounded-lg shadow-lg p-4 <?php echo $alert['type'] == 'success' ? 'bg-green-100 text-green-700 border-green-400' : ($alert['type'] == 'error' ? 'bg-red-100 text-red-700 border-red-400' : 'bg-blue-100 text-blue-700 border-blue-400'); ?> border-l-4">
        <div class="flex items-center">
            <i class="fas fa-<?php echo $alert['type'] == 'success' ? 'check-circle' : ($alert['type'] == 'error' ? 'exclamation-circle' : 'info-circle'); ?> mr-2"></i>
            <span><?php echo $alert['message']; ?></span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</div>
<?php endif; ?>