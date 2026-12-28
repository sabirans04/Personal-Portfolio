<?php
$includeContactScript = $includeContactScript ?? false;
?>
   <script src="/assets/js/script.js" defer></script>
<?php if ($includeContactScript): ?>
   <script type="module" src="/assets/js/contact.js"></script>
<?php endif; ?>
</body>

</html>
