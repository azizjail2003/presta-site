{extends file='parent:catalog/product.tpl'}

{block name='product_prices'}
  {$smarty.block.parent}
  
  {* Added as per the PDF requirement: "Ajouter un bloc 'Info livraison' (texte) sur la fiche produit (FO)" *}
  <div class="nutrisport-delivery-info mt-3">
    <i class="material-icons">local_shipping</i>
    <span><strong>Info livraison :</strong> Expédition sous 24h ouvrées. Retours prolongés à 30 jours.</span>
  </div>
{/block}
