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

/* @Modules/productcomments/config/admin/services.yml */
class __TwigTemplate_b81b6694904f704a54390e12299c2d1d extends Template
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
        echo "imports:
  - { resource: ../common.yml }

services:
    product_comment_criterion_form_data_provider:
        class: 'PrestaShop\\Module\\ProductComment\\Form\\ProductCommentCriterionFormDataProvider'
        public: true
        arguments:
            - '@product_comment_criterion_repository'
            - '@prestashop.core.admin.lang.repository'
            
    product_comment_criterion_form_data_handler:
        class: 'PrestaShop\\Module\\ProductComment\\Form\\ProductCommentCriterionFormDataHandler'
        public: true
        arguments:
            - '@product_comment_criterion_repository'
            - '@prestashop.core.admin.lang.repository'
            - '@doctrine.orm.default_entity_manager'";
    }

    public function getTemplateName()
    {
        return "@Modules/productcomments/config/admin/services.yml";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/productcomments/config/admin/services.yml", "/var/www/html/modules/productcomments/config/admin/services.yml");
    }
}
