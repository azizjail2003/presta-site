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

/* @Modules/ps_categoryproducts/config_fr.xml */
class __TwigTemplate_1f9b7a4a9c69f97e6636303fc3e906d7 extends Template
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
    <name>ps_categoryproducts</name>
    <displayName><![CDATA[Produits dans la m&ecirc;me cat&eacute;gorie]]></displayName>
    <version><![CDATA[1.0.7]]></version>
    <description><![CDATA[Affichez des articles de la m&ecirc;me cat&eacute;gorie sur toutes vos pages produits.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[pricing_promotion]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>1</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_categoryproducts/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_categoryproducts/config_fr.xml", "/var/www/html/modules/ps_categoryproducts/config_fr.xml");
    }
}
