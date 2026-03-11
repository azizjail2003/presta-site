<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:24
  from '/var/www/html/themes/hummingbird_child/templates/checkout/cart.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c086ee853_78208739',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8f9d3a11a2bc9085ca57ec43a89612b03f678cbf' => 
    array (
      0 => '/var/www/html/themes/hummingbird_child/templates/checkout/cart.tpl',
      1 => 1773176466,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c086ee853_78208739 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11166757269b08c086ee024_13444658', 'cart_summary');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'parent:checkout/cart.tpl');
}
/* {block 'cart_summary'} */
class Block_11166757269b08c086ee024_13444658 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cart_summary' => 
  array (
    0 => 'Block_11166757269b08c086ee024_13444658',
  ),
);
public $prepend = 'true';
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <div class="alert alert-info mb-3" role="alert">
    <i class="material-icons">info_outline</i>
    Besoin d'aide avec votre commande NutriSport ? Contactez-nous au <strong>0800 123 456</strong>.
  </div>
<?php
}
}
/* {/block 'cart_summary'} */
}
