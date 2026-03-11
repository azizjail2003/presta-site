<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:24
  from 'parent:checkoutcart.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c0870aad3_50414102',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '478ba0203053836ec4115d904aca19fe56ce20ef' => 
    array (
      0 => 'parent:checkoutcart.tpl',
      1 => 1750078800,
      2 => 'parent',
    ),
  ),
  'includes' => 
  array (
    'file:checkout/_partials/cart-detailed.tpl' => 1,
    'file:checkout/_partials/cart-detailed-totals.tpl' => 1,
    'file:checkout/_partials/cart-detailed-actions.tpl' => 1,
  ),
),false)) {
function content_69b08c0870aad3_50414102 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_74526685069b08c08701500_22137977', 'content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'cart_overview'} */
class Block_165188960369b08c08703852_37007362 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php $_smarty_tpl->_subTemplateRender('file:checkout/_partials/cart-detailed.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('cart'=>$_smarty_tpl->tpl_vars['cart']->value), 0, false);
?>
        <?php
}
}
/* {/block 'cart_overview'} */
/* {block 'continue_shopping'} */
class Block_7574259069b08c08705dc3_04800202 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <a class="btn btn-outline-primary btn-with-icon" href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['pages']['index'], ENT_QUOTES, 'UTF-8');?>
">
            <i class="material-icons rtl-flip" aria-hidden="true">chevron_left</i>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Continue shopping','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

          </a>
        <?php
}
}
/* {/block 'continue_shopping'} */
/* {block 'hook_shopping_cart_footer'} */
class Block_55168481069b08c08707ef2_79510006 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayShoppingCartFooter'),$_smarty_tpl ) );?>

        <?php
}
}
/* {/block 'hook_shopping_cart_footer'} */
/* {block 'hook_shopping_cart'} */
class Block_86441840769b08c08709020_57618848 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayShoppingCart'),$_smarty_tpl ) );?>

          <?php
}
}
/* {/block 'hook_shopping_cart'} */
/* {block 'cart_totals'} */
class Block_207946373069b08c08709520_47852561 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php $_smarty_tpl->_subTemplateRender('file:checkout/_partials/cart-detailed-totals.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('cart'=>$_smarty_tpl->tpl_vars['cart']->value), 0, false);
?>
          <?php
}
}
/* {/block 'cart_totals'} */
/* {block 'cart_actions'} */
class Block_140652822069b08c08709b67_71525876 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php $_smarty_tpl->_subTemplateRender('file:checkout/_partials/cart-detailed-actions.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('cart'=>$_smarty_tpl->tpl_vars['cart']->value), 0, false);
?>
          <?php
}
}
/* {/block 'cart_actions'} */
/* {block 'cart_summary'} */
class Block_125097561469b08c08708e00_04471352 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div class="card cart-summary">
          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_86441840769b08c08709020_57618848', 'hook_shopping_cart', $this->tplIndex);
?>


          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_207946373069b08c08709520_47852561', 'cart_totals', $this->tplIndex);
?>


          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_140652822069b08c08709b67_71525876', 'cart_actions', $this->tplIndex);
?>

        </div>
      <?php
}
}
/* {/block 'cart_summary'} */
/* {block 'hook_reassurance'} */
class Block_104519623169b08c0870a245_75734532 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayReassurance'),$_smarty_tpl ) );?>

      <?php
}
}
/* {/block 'hook_reassurance'} */
/* {block 'content'} */
class Block_74526685069b08c08701500_22137977 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_74526685069b08c08701500_22137977',
  ),
  'cart_overview' => 
  array (
    0 => 'Block_165188960369b08c08703852_37007362',
  ),
  'continue_shopping' => 
  array (
    0 => 'Block_7574259069b08c08705dc3_04800202',
  ),
  'hook_shopping_cart_footer' => 
  array (
    0 => 'Block_55168481069b08c08707ef2_79510006',
  ),
  'cart_summary' => 
  array (
    0 => 'Block_125097561469b08c08708e00_04471352',
  ),
  'hook_shopping_cart' => 
  array (
    0 => 'Block_86441840769b08c08709020_57618848',
  ),
  'cart_totals' => 
  array (
    0 => 'Block_207946373069b08c08709520_47852561',
  ),
  'cart_actions' => 
  array (
    0 => 'Block_140652822069b08c08709b67_71525876',
  ),
  'hook_reassurance' => 
  array (
    0 => 'Block_104519623169b08c0870a245_75734532',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <div class="cart-grid row">
    <!-- Left Block: cart product informations & shpping -->
    <div class="cart-grid__body col-lg-8">
      <h1 class="h4"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Shopping Cart','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
</h1>

      <!-- cart products detailed -->
      <div class="cart-container mb-3">
        <div class="js-cart-update-alert" data-alert="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'has been removed from the cart.','d'=>'Shop.Theme.Actions','js'=>1),$_smarty_tpl ) );?>
"></div>
        
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_165188960369b08c08703852_37007362', 'cart_overview', $this->tplIndex);
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7574259069b08c08705dc3_04800202', 'continue_shopping', $this->tplIndex);
?>


        <!-- shipping informations -->
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_55168481069b08c08707ef2_79510006', 'hook_shopping_cart_footer', $this->tplIndex);
?>

      </div>
    </div>


    <!-- Right Block: cart subtotal & cart total -->
    <div class="cart-grid__right col-lg-4">
      <h2 class="h4"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Order summary','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
</h2>
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_125097561469b08c08708e00_04471352', 'cart_summary', $this->tplIndex);
?>


      <hr />

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_104519623169b08c0870a245_75734532', 'hook_reassurance', $this->tplIndex);
?>

    </div>
  </div>

  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayCrossSellingShoppingCart'),$_smarty_tpl ) );?>

<?php
}
}
/* {/block 'content'} */
}
