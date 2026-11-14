<div id="<?php echo $modal_id ?? 'genericModal'; ?>" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold"><?php echo $modal_title ?? 'Modal Title'; ?></h3>
            <button onclick="closeModal('<?php echo $modal_id ?? 'genericModal'; ?>')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4">
            <?php echo $modal_content ?? ''; ?>
        </div>
        <div class="p-4 border-t flex justify-end space-x-2">
            <button onclick="closeModal('<?php echo $modal_id ?? 'genericModal'; ?>')" class="px-4 py-2 border rounded-lg">Cancel</button>
            <button onclick="<?php echo $modal_action ?? ''; ?>" class="px-4 py-2 bg-pink-600 text-white rounded-lg">Confirm</button>
        </div>
    </div>
</div>

<script>
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
</script>