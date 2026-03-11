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

/* @Modules/ps_dataprivacy/config_fr.xml */
class __TwigTemplate_4ec0366f7c1251081917e56e3ba9ede2 extends Template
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
    <name>ps_dataprivacy</name>
    <displayName><![CDATA[Bloc confidentialit&eacute; des donn&eacute;es clients]]></displayName>
    <version><![CDATA[2.1.1]]></version>
    <description><![CDATA[Rassurez vos clients en leur indiquant que vous avez &agrave; coeur de prot&eacute;ger leur confidentialit&eacute; dans un court avertissement.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[administration]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_dataprivacy/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_dataprivacy/config_fr.xml", "/var/www/html/modules/ps_dataprivacy/config_fr.xml");
    }
}
