<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* @Modules/ps_reminder/mails/fr/followup_1.txt */
class __TwigTemplate_73128ebcdc11ac412acc7df7b9cc7f8a extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        echo " 

{shop_url}

Hi {firstname} {lastname},

Your cart at {shop_name}

Thanks for your visit. However, it looks like you did not complete your purchase.

Your cart has been saved, you can go back to your order on our shop: {shop_url}

We are pleased to offer you a discount of {amount}% off your next order. And this offer is valid for {days} days, so do not wait any longer!

Your voucher code on {shop_name}

Here is your VOUCHER CODE: {voucher_num}

Enter this code in your shopping cart to get the discount.

[{shop_name}]({shop_url})

Powered by [PrestaShop](https://www.prestashop-project.org/)
";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_reminder/mails/fr/followup_1.txt";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_reminder/mails/fr/followup_1.txt", "/var/www/html/modules/ps_reminder/mails/fr/followup_1.txt");
    }
}
