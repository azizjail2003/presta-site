<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:22
  from '/var/www/html/modules/ps_module_expiry_date/views/templates/hook/product_expiry.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c061b78b4_78883055',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3cea1c4a4e4c85bc240c8fd23ea2082943eadb61' => 
    array (
      0 => '/var/www/html/modules/ps_module_expiry_date/views/templates/hook/product_expiry.tpl',
      1 => 1773163996,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c061b78b4_78883055 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

<?php if ((isset($_smarty_tpl->tpl_vars['expiry_date']->value)) && $_smarty_tpl->tpl_vars['expiry_date']->value) {?>
  <div class="product-expiry-info mt-2 mb-2">
    <span>
      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Expire le :','mod'=>'ps_module_expiry_date'),$_smarty_tpl ) );?>
 <strong><?php echo htmlspecialchars((string) smarty_modifier_date_format($_smarty_tpl->tpl_vars['expiry_date']->value,"%d/%m/%Y"), ENT_QUOTES, 'UTF-8');?>
</strong>
    </span>
  </div>
<?php }
}
}
