<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:22
  from '/var/www/html/themes/hummingbird/templates/components/toast-container.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c064f2747_71677367',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '63cee4a349943b81c4fc60d7a0b46c0dd72cd20c' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/components/toast-container.tpl',
      1 => 1750078800,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:components/toast.tpl' => 1,
  ),
),false)) {
function content_69b08c064f2747_71677367 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_assignInScope('componentName', 'toast-container');?>

<div class="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['componentName']->value, ENT_QUOTES, 'UTF-8');?>
 position-fixed top-0 end-0 p-3" id="js-<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['componentName']->value, ENT_QUOTES, 'UTF-8');?>
">
    <?php $_smarty_tpl->_subTemplateRender('file:components/toast.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</div>
<?php }
}
