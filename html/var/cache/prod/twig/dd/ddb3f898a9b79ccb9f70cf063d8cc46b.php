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

/* @Modules/ps_emailsubscription/config_fr.xml */
class __TwigTemplate_52729957d8c3875e37de949dcca0549a extends Template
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
    <name>ps_emailsubscription</name>
    <displayName><![CDATA[Inscription &agrave; la newsletter]]></displayName>
    <version><![CDATA[2.8.2]]></version>
    <description><![CDATA[Restez en contact avec vos clients en ajoutant un formulaire d&#039;inscription &agrave; votre newsletter sur votre boutique en ligne. ]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[pricing_promotion]]></tab>
\t<confirmUninstall><![CDATA[Êtes-vous sûr de vouloir supprimer tous vos contacts ?]]></confirmUninstall>
    <is_configurable>1</is_configurable>
    <need_instance>0</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_emailsubscription/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_emailsubscription/config_fr.xml", "/var/www/html/modules/ps_emailsubscription/config_fr.xml");
    }
}
