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

/* @Modules/ps_emailalerts/mails/fr/new_order.txt */
class __TwigTemplate_03e81a8c2b8a3fa7c48046d3c8982a17 extends Template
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

Congratulations!

A new order was placed on {shop_name} by the following customer: {firstname} {lastname} ({email})

Order details

Order: {order_name} Placed on {date}

Payment: {payment}

Reference\tProduct\tUnit price\tQuantity\tTotal price   {items}
Products\t{total_products}
Discounts\t{total_discounts}
Gift-wrapping\t{total_wrapping}
Shipping\t{total_shipping}
Including total tax\t{total_tax_paid}
Total paid\t{total_paid}

Carrier

Carrier: {carrier}

Payment: {payment}

Delivery address

{delivery_block_html}

Billing address

{invoice_block_html}

Customer message:

{message}

[{shop_name}]({shop_url})

Powered by [PrestaShop](https://www.prestashop-project.org/)
";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_emailalerts/mails/fr/new_order.txt";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_emailalerts/mails/fr/new_order.txt", "/var/www/html/modules/ps_emailalerts/mails/fr/new_order.txt");
    }
}
