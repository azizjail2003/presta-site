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

/* @Modules/referralprogram/mails/fr/referralprogram-voucher.txt */
class __TwigTemplate_20e48170f60cb84ea1cf3a5f902917f8 extends Template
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

Sponsorship Program

We have created a voucher in your name for referring a friend.
Here is the code of your voucher: {voucher_num}, with an amount of {voucher_num}

Simply copy/paste this code during the payment process for your next order.

[{shop_name}]({shop_url})

Powered by [PrestaShop](https://www.prestashop-project.org/)
";
    }

    public function getTemplateName()
    {
        return "@Modules/referralprogram/mails/fr/referralprogram-voucher.txt";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/referralprogram/mails/fr/referralprogram-voucher.txt", "/var/www/html/modules/referralprogram/mails/fr/referralprogram-voucher.txt");
    }
}
