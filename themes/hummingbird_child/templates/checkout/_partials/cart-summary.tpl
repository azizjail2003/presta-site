{extends file='parent:checkout/_partials/cart-summary.tpl'}

{block name='hook_checkout_summary_top'}
  {$smarty.block.parent}
  <div class="alert alert-info mt-3" role="alert">
    <i class="material-icons">info_outline</i>
    Besoin d'aide avec votre commande NutriSport ? Contactez-nous au <strong>0800 123 456</strong>.
  </div>
{/block}
