<div class="bg-white rounded-lg shadow <?php echo $card_class ?? ''; ?>">
    <?php if (isset($card_header)): ?>
    <div class="p-4 border-b <?php echo $header_class ?? ''; ?>">
        <?php echo $card_header; ?>
    </div>
    <?php endif; ?>
    
    <div class="p-4 <?php echo $body_class ?? ''; ?>">
        <?php echo $card_body ?? ''; ?>
    </div>
    
    <?php if (isset($card_footer)): ?>
    <div class="p-4 border-t bg-gray-50 <?php echo $footer_class ?? ''; ?>">
        <?php echo $card_footer; ?>
    </div>
    <?php endif; ?>
</div>