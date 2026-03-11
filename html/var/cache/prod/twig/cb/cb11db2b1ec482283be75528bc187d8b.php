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

/* @Modules/ps_banner/config_fr.xml */
class __TwigTemplate_4d0f4ab65d03bac7faa4bb0c3f1abf34 extends Template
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
    <name>ps_banner</name>
    <displayName><![CDATA[Banni&egrave;re]]></displayName>
    <version><![CDATA[2.1.2]]></version>
    <description><![CDATA[Ajoutez une banni&egrave;re &agrave; votre page d&#039;accueil pour mettre en avant vos offres sp&eacute;ciales ou nouveaux produits de fa&ccedil;on visuelle et attrayante.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[front_office_features]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_banner/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_banner/config_fr.xml", "/var/www/html/modules/ps_banner/config_fr.xml");
    }
}
