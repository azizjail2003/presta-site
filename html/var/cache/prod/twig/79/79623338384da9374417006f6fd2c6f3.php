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

/* @Modules/referralprogram/mails/fr/referralprogram-invitation.txt */
class __TwigTemplate_afe2b07c3d20cecace26c8135f282613 extends Template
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

{firstname_friend} {lastname_friend}, Join us!

Your friend {firstname} {lastname} wants to refer you on [{shop_name}]({shop_url})!

We are pleased to offer you a voucher worth {discount} that you can use on your next order. Get referred and earn a discount voucher of {discount}!

[It's very easy to sign up, just click here!]({link})

When signing up, don't forget to provide the email address of your referring friend: {email}.

Best regards,

[{shop_name}]({shop_url})

Powered by [PrestaShop](https://www.prestashop-project.org/)
";
    }

    public function getTemplateName()
    {
        return "@Modules/referralprogram/mails/fr/referralprogram-invitation.txt";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/referralprogram/mails/fr/referralprogram-invitation.txt", "/var/www/html/modules/referralprogram/mails/fr/referralprogram-invitation.txt");
    }
}
