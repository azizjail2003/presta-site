<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:22
  from 'module:ps_customeraccountlinksps_customeraccountlinks.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c063e5dc7_06642742',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '42f9461127ce7396a601c2484841253ea5ba658f' => 
    array (
      0 => 'module:ps_customeraccountlinksps_customeraccountlinks.tpl',
      1 => 1750078800,
      2 => 'module',
    ),
  ),
  'cache_lifetime' => 31536000,
),true)) {
function content_69b08c063e5dc7_06642742 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_tplFunction->registerTplFunctions($_smarty_tpl, array (
  'renderLogo' => 
  array (
    'compiled_filepath' => '/var/www/html/var/cache/prod/smarty/compile/hummingbird_childlayouts_layout_full_width_tpl/4f/52/b8/4f52b86c492811f326cd6ad0436986c89ec9c43c_2.file.helpers.tpl.php',
    'uid' => '4f52b86c492811f326cd6ad0436986c89ec9c43c',
    'call_name' => 'smarty_template_function_renderLogo_106906304869b08c05caed90_00275344',
  ),
));
?>
<div id="block-myaccount-infos" class="footer__block col-md-6 col-lg-3">
  <p class="footer__block__title d-none d-md-flex">
    <a href="http://localhost:8090/mon-compte" rel="nofollow">
      Votre compte
    </a>
  </p>

  <div role="button" class="footer__block__toggle d-md-none collapsed" data-bs-target="#footer_account_list" data-bs-toggle="collapse" aria-expanded="false">
    <span class="footer__block__title">Votre compte</span>
    <i class="material-icons" aria-hidden="true">arrow_drop_down</i>
  </div>
  <ul class="footer__block__content footer__block__content-list collapse" id="footer_account_list">
          <li><a href="http://localhost:8090/suivi-commande-invite" title="Suivi de commande" rel="nofollow">Suivi de commande</a></li>
      <li><a href="http://localhost:8090/mon-compte" title="Identifiez-vous" rel="nofollow">Connexion</a></li>
      <li><a href="http://localhost:8090/inscription" title="Créez votre compte" rel="nofollow">Créez votre compte</a></li>
      
    	</ul>
</div>
<?php }
}
