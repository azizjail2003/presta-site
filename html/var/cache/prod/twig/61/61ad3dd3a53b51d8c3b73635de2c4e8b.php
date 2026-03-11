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

/* @Modules/ps_crossselling/config_fr.xml */
class __TwigTemplate_6a5b8c68edcc6ac5b57f4cfffa41c13d extends Template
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
    <name>ps_crossselling</name>
    <displayName><![CDATA[Vente crois&eacute;e]]></displayName>
    <version><![CDATA[2.0.2]]></version>
    <description><![CDATA[Offrez &agrave; vos clients la possibilit&eacute; d&#039;acheter des articles associ&eacute;s lorsqu&#039;ils consultent une page produit. ]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[pricing_promotion]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_crossselling/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_crossselling/config_fr.xml", "/var/www/html/modules/ps_crossselling/config_fr.xml");
    }
}
