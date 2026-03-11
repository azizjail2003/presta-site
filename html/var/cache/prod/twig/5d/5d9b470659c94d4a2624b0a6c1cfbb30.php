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

/* @Modules/ps_googleanalytics/upgrade/upgrade-5.0.0.php */
class __TwigTemplate_fb07a8907036586a0a60e08470a69305 extends Template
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
        echo "<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * International Registered Trademark & Property of PrestaShop SA
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Ps_Googleanalytics \$object
 */
function upgrade_module_5_0_0(\$object)
{
    \$database = new PrestaShop\\Module\\Ps_Googleanalytics\\Database\\Install(\$object);

    return
        Configuration::deleteByName('GA_V4_ENABLED') &&
        \$object->registerHook('actionValidateOrder') &&
        \$object->unregisterHook('actionCartSave') &&
        \$object->registerHook('actionCartUpdateQuantityBefore') &&
        \$object->registerHook('actionObjectProductInCartDeleteBefore') &&
        \$database->installTab() &&
        Configuration::updateValue('GA_BACKLOAD_ENABLED', false) &&
        Configuration::updateValue('GA_BACKLOAD_DAYS', 30);
}
";
    }

    public function getTemplateName()
    {
        return "@Modules/ps_googleanalytics/upgrade/upgrade-5.0.0.php";
    }

    public function getDebugInfo()
    {
        return array (  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@Modules/ps_googleanalytics/upgrade/upgrade-5.0.0.php", "/var/www/html/modules/ps_googleanalytics/upgrade/upgrade-5.0.0.php");
    }
}
