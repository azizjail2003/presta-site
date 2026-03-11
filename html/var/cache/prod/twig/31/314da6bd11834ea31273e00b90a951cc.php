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

/* @Modules/statssearch/config_fr.xml */
class __TwigTemplate_a7cf189aba5ae6932dd47ed0a03dee77 extends Template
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
    <name>statssearch</name>
    <displayName><![CDATA[Recherches de la boutique]]></displayName>
    <version><![CDATA[2.0.2]]></version>
    <description><![CDATA[Enrichissez vos statistiques en ajoutant un onglet indiquant les mots-cl&eacute;s recherch&eacute;s par vos visiteurs.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[analytics_stats]]></tab>
    <is_configurable>0</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/statssearch/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/statssearch/config_fr.xml", "/var/www/html/modules/statssearch/config_fr.xml");
    }
}
