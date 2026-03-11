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

/* @Modules/dashactivity/config_fr.xml */
class __TwigTemplate_4d997edf01a7c4bb8c2e4110852db797 extends Template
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
    <name>dashactivity</name>
    <displayName><![CDATA[Tableau de bord de l&#039;activit&eacute;]]></displayName>
    <version><![CDATA[2.1.1]]></version>
    <description><![CDATA[D&eacute;couvrez tout ce qui se passe sur votre boutique en ligne en un clin d&rsquo;&oelig;il gr&acirc;ce &agrave; une liste de KPI dans votre tableau de bord.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[administration]]></tab>
    <is_configurable>0</is_configurable>
    <need_instance>1</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/dashactivity/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/dashactivity/config_fr.xml", "/var/www/html/modules/dashactivity/config_fr.xml");
    }
}
