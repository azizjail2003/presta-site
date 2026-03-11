<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:24
  from '/var/www/html/themes/hummingbird/templates/catalog/_partials/product-flags.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c088db5e9_28511095',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4fe3b2fdb062d05a509083d69ee4a7cfcad18d1b' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/product-flags.tpl',
      1 => 1750078800,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c088db5e9_28511095 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '136447608469b08c088d9566_38521207';
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_39755834369b08c088da489_36900907', 'product_flags');
?>

<?php }
/* {block 'product_flags'} */
class Block_39755834369b08c088da489_36900907 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_flags' => 
  array (
    0 => 'Block_39755834369b08c088da489_36900907',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <ul class="product-flags js-product-flags">
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['flags'], 'flag');
$_smarty_tpl->tpl_vars['flag']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['flag']->value) {
$_smarty_tpl->tpl_vars['flag']->do_else = false;
?>
      <li class="badge <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['flag']->value['type'], ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['flag']->value['label'], ENT_QUOTES, 'UTF-8');?>
</li>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
  </ul>
<?php
}
}
/* {/block 'product_flags'} */
}
