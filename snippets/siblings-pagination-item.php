<?php

use Kirby\Content\Field;

// A field holds plain text, a string holds HTML built by the site
if ($label instanceof Field) {
  $label = html($label);
}
?>
<p <?php echo attr($attrs ?? []); ?>>
<?php echo Html::a($href, [$label . Html::span('', ['class' => 'siblings-pagination__item-icon'])]); ?>
</p>
