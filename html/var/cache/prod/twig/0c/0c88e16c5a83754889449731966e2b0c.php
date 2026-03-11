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

/* @Modules/ps_socialfollow/config_fr.xml */
class __TwigTemplate_66da287e0d6c20a03b027b6fcbea6d5d extends Template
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
    <name>ps_socialfollow</name>
    <displayName><![CDATA[Liens de suivi sur r&eacute;seaux sociaux]]></displayName>
    <version><![CDATA[2.3.2]]></version>
    <description><![CDATA[Facebook, Twitter, montrez &agrave; vos clients o&ugrave; ils peuvent vous
suivre pour d&eacute;velopper votre communaut&eacute;.]]></description>
    <author><![CDATA[PrestaShop]]></author>
    <tab><![CDATA[advertising_marketing]]></tab>
    <is_configurable>1</is_configurable>
    <need_instance>1</need_instance>
</module>";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_socialfollow/config_fr.xml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_socialfollow/config_fr.xml", "/var/www/html/modules/ps_socialfollow/config_fr.xml");
    }
}
