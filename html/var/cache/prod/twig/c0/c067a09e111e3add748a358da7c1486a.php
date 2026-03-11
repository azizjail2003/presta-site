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

/* @Modules/ps_featuredproducts/config_fr.xml */
class __TwigTemplate_7af265a1875380b263a01f71c641257f extends Template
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
    <name>ps_featuredproducts</name>
    <displayName><![CDATA[Produits phares]]></displayName>
    <version><![CDATA[2.1.5]]></version>
    <description><![CDATA[Mettez en avant les articles d&rsquo;une cat&eacute;gorie de votre choix pour am&eacute;liorer l&rsquo;exp&eacute;rience de vos clients gr&acirc;ce &agrave; une page d&rsquo;accueil dynamique.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_featuredproducts/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_featuredproducts/config_fr.xml", "/var/www/html/modules/ps_featuredproducts/config_fr.xml");
    }
}
