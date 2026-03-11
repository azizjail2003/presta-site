<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:24
  from '/var/www/html/themes/hummingbird/templates/checkout/_partials/cart-voucher.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c087fa358_34685208',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd4a024ad72ee608207e69c2a32c379ff9e0db018' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/checkout/_partials/cart-voucher.tpl',
      1 => 1750078800,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69b08c087fa358_34685208 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
if ($_smarty_tpl->tpl_vars['cart']->value['vouchers']['allowed']) {?>
  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_118352341169b08c087f3c71_10208058', 'cart_voucher');
?>

<?php }
}
/* {block 'cart_voucher_list'} */
class Block_176610250669b08c087f4238_94981334 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <ul class="cart-voucher__list">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['cart']->value['vouchers']['added'], 'voucher');
$_smarty_tpl->tpl_vars['voucher']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['voucher']->value) {
$_smarty_tpl->tpl_vars['voucher']->do_else = false;
?>
              <li class="cart-voucher__item row">
                <span class="cart-voucher__name col"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['voucher']->value['name'], ENT_QUOTES, 'UTF-8');?>
</span>
                <div class="d-flex align-items-center justify-content-end col">
                  <span class="fw-bold"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['voucher']->value['reduction_formatted'], ENT_QUOTES, 'UTF-8');?>
</span>
                    <?php if ((isset($_smarty_tpl->tpl_vars['voucher']->value['code'])) && $_smarty_tpl->tpl_vars['voucher']->value['code'] !== '') {?>
                      <a href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['voucher']->value['delete_url'], ENT_QUOTES, 'UTF-8');?>
" class="ms-2" data-link-action="remove-voucher"><i class="material-icons" title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Remove Voucher','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
">&#xE872;</i></a>
                    <?php }?>
                </div>
              </li>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </ul>
        <?php
}
}
/* {/block 'cart_voucher_list'} */
/* {block 'cart_voucher_form'} */
class Block_37706823369b08c087f6d15_06641483 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <form action="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['pages']['cart'], ENT_QUOTES, 'UTF-8');?>
" data-link-action="add-voucher" class="d-flex" method="post">
                  <input type="hidden" name="token" value="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['static_token']->value, ENT_QUOTES, 'UTF-8');?>
">
                  <input type="hidden" name="addDiscount" value="1">
                  <input class="form-control" type="text" name="discount_name" placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Paste your voucher here','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
">
                  <button type="submit" class="btn btn-primary ms-2"><span><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Apply','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
</span></button>
                </form>
              <?php
}
}
/* {/block 'cart_voucher_form'} */
/* {block 'cart_voucher_notifications'} */
class Block_108330155769b08c087f7a20_06080124 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <div class="alert alert-danger js-error mt-2" role="alert" style="display: none;">
                  <i class="material-icons" aria-hidden="true">&#xE001;</i><span class="ml-1 js-error-text"></span>
                </div>
              <?php
}
}
/* {/block 'cart_voucher_notifications'} */
/* {block 'cart_voucher'} */
class Block_118352341169b08c087f3c71_10208058 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cart_voucher' => 
  array (
    0 => 'Block_118352341169b08c087f3c71_10208058',
  ),
  'cart_voucher_list' => 
  array (
    0 => 'Block_176610250669b08c087f4238_94981334',
  ),
  'cart_voucher_form' => 
  array (
    0 => 'Block_37706823369b08c087f6d15_06641483',
  ),
  'cart_voucher_notifications' => 
  array (
    0 => 'Block_108330155769b08c087f7a20_06080124',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.count.php','function'=>'smarty_modifier_count',),));
?>

    <div class="cart-voucher js-cart-voucher">
      <?php if ($_smarty_tpl->tpl_vars['cart']->value['vouchers']['added']) {?>
        <hr />

        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_176610250669b08c087f4238_94981334', 'cart_voucher_list', $this->tplIndex);
?>

      <?php }?>
    
      <hr />

      <div class="accordion">
        <div class="accordion-item bg-transparent">
          <button class="accordion-button collapsed px-0 bg-transparent" type="button" data-bs-target="#promo-code" data-bs-toggle="collapse" aria-expanded="false">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Promo code','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>

          </button>

          <div id="promo-code" class="accordion-collapse collapse">
            <div class="accordion-body px-0">
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_37706823369b08c087f6d15_06641483', 'cart_voucher_form', $this->tplIndex);
?>


              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_108330155769b08c087f7a20_06080124', 'cart_voucher_notifications', $this->tplIndex);
?>

            </div>
          </div>
        </div>
      </div>

      <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['cart']->value['discounts']) > 0) {?>
        <hr />

        <p class="fw-bold fs-6">
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Take advantage of our exclusive offers:','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

        </p>

        <ul class="js-discount cart-voucher__offers">
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['cart']->value['discounts'], 'discount');
$_smarty_tpl->tpl_vars['discount']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['discount']->value) {
$_smarty_tpl->tpl_vars['discount']->do_else = false;
?>
            <li class="cart-voucher__code">
              <span class="js-code btn btn-link p-0 lh-1"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['discount']->value['code'], ENT_QUOTES, 'UTF-8');?>
</span> - <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['discount']->value['name'], ENT_QUOTES, 'UTF-8');?>

            </li>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </ul>
      <?php }?>
    </div>
  <?php
}
}
/* {/block 'cart_voucher'} */
}
