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

/* @Modules/ps_currencyselector/config_fr.xml */
class __TwigTemplate_6e32b3e8bf35e13651c81b152fa403c5 extends Template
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
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>
<module>
    <name>ps_currencyselector</name>
    <displayName><![CDATA[Bloc devises]]></displayName>
    <version><![CDATA[2.1.1]]></version>
    <description><![CDATA[Offrez &agrave; vos clients la possibilit&eacute; d&#039;acheter des articles associ&eacute;s lorsqu&#039;ils consultent une page produit. ]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[front_office_features]]></tab>
    <is_configurable>0</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_currencyselector/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_currencyselector/config_fr.xml", "/var/www/html/modules/ps_currencyselector/config_fr.xml");
    }
}
