<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:22
  from 'module:productcommentsviewstemplateshookaveragegradestars.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c0623cdd9_80620001',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '03235412c82fe3af55539163b9c3686a7a1ffea4' => 
    array (
      0 => 'module:productcommentsviewstemplateshookaveragegradestars.tpl',
      1 => 1750078800,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c0623cdd9_80620001 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.number_format.php','function'=>'smarty_modifier_number_format',),));
?>

<?php if ($_smarty_tpl->tpl_vars['nb_comments']->value != 0) {?>
  <div class="comments-note">
    <div class="grade-stars" data-grade="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['grade']->value, ENT_QUOTES, 'UTF-8');?>
"></div>
    <?php if ((isset($_smarty_tpl->tpl_vars['showNbComments']->value)) && $_smarty_tpl->tpl_vars['showNbComments']->value) {?>
      <div class="comments-number">(<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['nb_comments']->value, ENT_QUOTES, 'UTF-8');?>
)</div>
    <?php } elseif ((isset($_smarty_tpl->tpl_vars['showGradeAverage']->value)) && $_smarty_tpl->tpl_vars['showGradeAverage']->value) {?>
      <div class="average-grade">(<?php echo htmlspecialchars((string) smarty_modifier_number_format($_smarty_tpl->tpl_vars['grade']->value,1), ENT_QUOTES, 'UTF-8');?>
)</div>
    <?php }?>
  </div>
<?php }
}
}
