<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:21
  from '/var/www/html/themes/hummingbird_child/templates/catalog/product.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c05c33e33_26435686',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '34dfc772fac55f4b7a06de4fe91f74dbdf922342' => 
    array (
      0 => '/var/www/html/themes/hummingbird_child/templates/catalog/product.tpl',
      1 => 1773162317,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c05c33e33_26435686 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_87351191369b08c05c33556_75753617', 'product_prices');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'parent:catalog/product.tpl');
}
/* {block 'product_prices'} */
class Block_87351191369b08c05c33556_75753617 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_prices' => 
  array (
    0 => 'Block_87351191369b08c05c33556_75753617',
  ),
);
public $append = 'true';
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="nutrisport-delivery-info mt-3">
    <i class="material-icons">local_shipping</i>
    <span><strong>Info livraison :</strong> Expédition sous 24h ouvrées. Retours prolongés à 30 jours.</span>
  </div>
<?php
}
}
/* {/block 'product_prices'} */
}
