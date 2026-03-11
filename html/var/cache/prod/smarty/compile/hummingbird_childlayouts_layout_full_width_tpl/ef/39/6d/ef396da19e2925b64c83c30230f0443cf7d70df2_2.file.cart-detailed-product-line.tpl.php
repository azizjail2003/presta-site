<?php
/* Smarty version 4.3.4, created on 2026-03-10 22:24:24
  from '/var/www/html/themes/hummingbird/templates/checkout/_partials/cart-detailed-product-line.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69b08c087b2c55_09623563',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ef396da19e2925b64c83c30230f0443cf7d70df2' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/checkout/_partials/cart-detailed-product-line.tpl',
      1 => 1750078800,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:catalog/_partials/product-customization-modal.tpl' => 1,
    'file:components/qty-input.tpl' => 1,
  ),
),false)) {
function content_69b08c087b2c55_09623563 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.count.php','function'=>'smarty_modifier_count',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>

<div class="product-line row">
  <?php $_smarty_tpl->_assignInScope('product_line_alert_id', call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'mt_rand' ][ 0 ], array( 10,100000 )));?>
  <div id="js-product-line-alert--<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product_line_alert_id']->value, ENT_QUOTES, 'UTF-8');?>
"></div>
  <div class="product-line__image col-4 col-sm-2">
    <a class="product-line__title product-line__item" href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['url'], ENT_QUOTES, 'UTF-8');?>
"
      data-id_customization="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'intval' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['id_customization'] )), ENT_QUOTES, 'UTF-8');?>
">
      <?php if ($_smarty_tpl->tpl_vars['product']->value['default_image']) {?>
        <picture>
          <?php if ((isset($_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['sources']['avif']))) {?>
            <source 
              srcset="
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['sources']['avif'], ENT_QUOTES, 'UTF-8');?>
,
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_m']['sources']['avif'], ENT_QUOTES, 'UTF-8');?>
 2x"
              type="image/avif"
            >
          <?php }?>

          <?php if ((isset($_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['sources']['webp']))) {?>
            <source 
              srcset="
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['sources']['webp'], ENT_QUOTES, 'UTF-8');?>
,
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_m']['sources']['webp'], ENT_QUOTES, 'UTF-8');?>
 2x"
              type="image/webp"
            >
          <?php }?>

          <img
            class="img-fluid"
            srcset="
              <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['url'], ENT_QUOTES, 'UTF-8');?>
,
              <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_m']['url'], ENT_QUOTES, 'UTF-8');?>
 2x"
            width="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['width'], ENT_QUOTES, 'UTF-8');?>
"
            height="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['default_image']['bySize']['default_xs']['height'], ENT_QUOTES, 'UTF-8');?>
"
            loading="lazy"
            alt="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['name'],'quotes' )), ENT_QUOTES, 'UTF-8');?>
"
            title="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['name'],'quotes' )), ENT_QUOTES, 'UTF-8');?>
"
          >
        </picture>
      <?php } else { ?>
        <picture>
          <?php if ((isset($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['sources']['avif']))) {?>
            <source 
              srcset="
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['sources']['avif'], ENT_QUOTES, 'UTF-8');?>
,
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_m']['sources']['avif'], ENT_QUOTES, 'UTF-8');?>
 2x"
              type="image/avif"
            >
          <?php }?>

          <?php if ((isset($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['sources']['webp']))) {?>
            <source 
              srcset="
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['sources']['webp'], ENT_QUOTES, 'UTF-8');?>
,
                <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_m']['sources']['webp'], ENT_QUOTES, 'UTF-8');?>
 2x"
              type="image/webp"
            >
          <?php }?>

          <img
            class="img-fluid"
            srcset="
              <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['url'], ENT_QUOTES, 'UTF-8');?>
,
              <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_m']['url'], ENT_QUOTES, 'UTF-8');?>
 2x"
            width="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['width'], ENT_QUOTES, 'UTF-8');?>
"
            height="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_xs']['height'], ENT_QUOTES, 'UTF-8');?>
"
            loading="lazy"
          >
        </picture>
      <?php }?>
    </a>
  </div>

  <div class="product-line__content col-8 col-sm-4 col-md-6">
    <a class="product-line__title product-line__item" href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['url'], ENT_QUOTES, 'UTF-8');?>
"
      data-id_customization="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'intval' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['id_customization'] )), ENT_QUOTES, 'UTF-8');?>
">
      <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['name'], ENT_QUOTES, 'UTF-8');?>

    </a>

    <?php if (is_array($_smarty_tpl->tpl_vars['product']->value['customizations']) && smarty_modifier_count($_smarty_tpl->tpl_vars['product']->value['customizations'])) {?>
      <?php $_smarty_tpl->_subTemplateRender('file:catalog/_partials/product-customization-modal.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('product'=>$_smarty_tpl->tpl_vars['product']->value), 0, false);
?>
    <?php }?>

    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['attributes'], 'value', false, 'attribute');
$_smarty_tpl->tpl_vars['value']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['attribute']->value => $_smarty_tpl->tpl_vars['value']->value) {
$_smarty_tpl->tpl_vars['value']->do_else = false;
?>
      <div class="product-line__info product-line__item <?php echo htmlspecialchars((string) mb_strtolower((string) $_smarty_tpl->tpl_vars['attribute']->value, 'UTF-8'), ENT_QUOTES, 'UTF-8');?>
">
        <span class="label"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['attribute']->value, ENT_QUOTES, 'UTF-8');?>
:</span>
        <span class="value"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['value']->value, ENT_QUOTES, 'UTF-8');?>
</span>
      </div>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayCartExtraProductInfo','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl ) );?>


    <div class="product-line__prices product-line__item">
      <div class="product-line__current">
        <span class="price"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['price'], ENT_QUOTES, 'UTF-8');?>
</span>
        <?php if ($_smarty_tpl->tpl_vars['product']->value['unit_price_full']) {?>
          <div class="unit-price-cart"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['unit_price_full'], ENT_QUOTES, 'UTF-8');?>
</div>
        <?php }?>
      </div>

      <?php if ($_smarty_tpl->tpl_vars['product']->value['has_discount']) {?>
        <div class="product-line__basic">
          <span class="product-line__regular"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['regular_price'], ENT_QUOTES, 'UTF-8');?>
</span>

          <?php if ($_smarty_tpl->tpl_vars['product']->value['discount_type'] === 'percentage') {?>
            <span class="discount badge discount">
              -<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['discount_percentage_absolute'], ENT_QUOTES, 'UTF-8');?>

            </span>
          <?php } else { ?>
            <span class="discount badge discount">
              -<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['discount_to_display'], ENT_QUOTES, 'UTF-8');?>

            </span>
          <?php }?>
        </div>
      <?php }?>
    </div>
  </div>

  <div class="col-4 d-block d-sm-none"></div>

  <div class="product-line__informations col-8 col-sm-6 col-md-4">
    <div class="row">
      <div class="quantity-button js-quantity-button col-12">
        <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['is_gift'])) {?>
          <span class="gift-quantity"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['quantity'], ENT_QUOTES, 'UTF-8');?>
</span>
        <?php } else { ?>
          <?php $_smarty_tpl->_subTemplateRender('file:components/qty-input.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('attributes'=>array("class"=>"js-cart-line-product-quantity form-control","name"=>"product-quantity-spin","data-update-url"=>((string)$_smarty_tpl->tpl_vars['product']->value['update_quantity_url']),"data-product-id"=>((string)$_smarty_tpl->tpl_vars['product']->value['id_product']),"data-alert-id"=>((string)$_smarty_tpl->tpl_vars['product_line_alert_id']->value),"value"=>((string)$_smarty_tpl->tpl_vars['product']->value['quantity']),"min"=>((string)$_smarty_tpl->tpl_vars['product']->value['minimal_quantity']))), 0, false);
?>
        <?php }?>
      </div>

      <div class="col-12">
        <?php if ($_smarty_tpl->tpl_vars['product']->value['has_discount']) {?>
          <div class="product-line__discount">
            <div class="price">
              <span class="product-line__price">
                <strong>
                  <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['is_gift'])) {?>
                    <span class="gift"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Gift','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
</span>
                  <?php } else { ?>
                    <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['total'], ENT_QUOTES, 'UTF-8');?>

                  <?php }?>
                </strong>
              </span>
            </div>
          </div>
        <?php } else { ?>
          <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['is_gift'])) {?>
            <span class="gift"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Gift','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>
</span>
          <?php } else { ?>
            <?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['total'], ENT_QUOTES, 'UTF-8');?>

          <?php }?>
        <?php }?>

        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayProductPriceBlock','product'=>$_smarty_tpl->tpl_vars['product']->value,'type'=>"unit_price"),$_smarty_tpl ) );?>

      </div>
    </div>
  </div>

  <div class="col-4 col-sm-2"></div>

  <div class="product-line__actions col-8 col-sm-10">
    <?php if (empty($_smarty_tpl->tpl_vars['product']->value['is_gift'])) {?>
      <a class="remove-from-cart" rel="nofollow" href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['product']->value['remove_from_cart_url'], ENT_QUOTES, 'UTF-8');?>
"
        data-link-action="delete-from-cart" data-id-product="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['id_product'],'javascript' )), ENT_QUOTES, 'UTF-8');?>
"
        data-id-product-attribute="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['id_product_attribute'],'javascript' )), ENT_QUOTES, 'UTF-8');?>
"
        data-id-customization="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['id_customization'],'javascript' )), ENT_QUOTES, 'UTF-8');?>
"
        data-product-url="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['url'],'javascript' )), ENT_QUOTES, 'UTF-8');?>
"
        data-product-name="<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['name'],'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
"
        >
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Remove','d'=>'Shop.Theme.Checkout'),$_smarty_tpl ) );?>

      </a>
    <?php }?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_38111723669b08c087b1da5_21424022', 'hook_cart_extra_product_actions');
?>

  </div>
</div>
<?php }
/* {block 'hook_cart_extra_product_actions'} */
class Block_38111723669b08c087b1da5_21424022 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'hook_cart_extra_product_actions' => 
  array (
    0 => 'Block_38111723669b08c087b1da5_21424022',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayCartExtraProductActions','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl ) );?>

    <?php
}
}
/* {/block 'hook_cart_extra_product_actions'} */
}
