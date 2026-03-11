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

/* @MailThemes/classic/components/header.html.twig */
class __TwigTemplate_6099c30b5259a0f75abf87f8ddcbc8c8 extends Template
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
        echo "<tr>
  <td align=\"center\" class=\"logo\" style=\"border-bottom: 4px solid #333333\">
    <a title=\"{shop_name}\" href=\"{shop_url}\" test=\"{shop_url}\">
      <img src=\"{shop_logo}\" alt=\"{shop_name}\" />
    </a>
  </td>
</tr>
";
    }

    public function getTemplateName()
    {
        return "@MailThemes/classic/components/header.html.twig";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@MailThemes/classic/components/header.html.twig", "/var/www/html/mails/themes/classic/components/header.html.twig");
    }
}
