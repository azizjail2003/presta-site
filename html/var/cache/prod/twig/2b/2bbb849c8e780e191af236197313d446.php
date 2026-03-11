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

/* @Modules/gsitemap/config_fr.xml */
class __TwigTemplate_e4a69d00f9fb0346d7a6e35a48f40330 extends Template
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
    <name>gsitemap</name>
    <displayName><![CDATA[Google Sitemaps]]></displayName>
    <version><![CDATA[4.4.0]]></version>
    <description><![CDATA[G&eacute;n&eacute;rez votre sitemap Google et maintenez-le &agrave; jour avec ce module.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[checkout]]></tab>
\t<confirmUninstall><![CDATA[Êtes-vous sûr de vouloir désinstaller ce module ?]]></confirmUninstall>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/gsitemap/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/gsitemap/config_fr.xml", "/var/www/html/modules/gsitemap/config_fr.xml");
    }
}
