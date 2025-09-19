<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* itop-portal-base/portal/templates/bricks/object/mode_view.html.twig */
class __TwigTemplate_7a220aab029d02be3da8897f1934f897 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'pFormButtons' => [$this, 'block_pFormButtons'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("mode_create", "Combodo\\iTop\\Portal\\Controller\\ObjectController"), "itop-portal-base/portal/templates/bricks/object/mode_view.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pFormButtons(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "\t";
        // line 7
        yield "\t";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", true, true, false, 7) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 7), "actions", [], "any", true, true, false, 7) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 7), "links", [], "any", true, true, false, 7)))) {
            // line 8
            yield "\t\t<div class=\"form_btn_misc\">
            ";
            // line 9
            yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("plugins_buttons", "Combodo\\iTop\\Portal\\Controller\\ObjectController"), "itop-portal-base/portal/templates/bricks/object/mode_view.html.twig", 9)->unwrap()->yield(CoreExtension::merge($context, ["aButtons" => CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 9)]));
            // line 10
            yield "\t\t</div>
\t";
        }
        // line 12
        yield "
\t";
        // line 13
        if ((array_key_exists("tIsModal", $context) && (($context["tIsModal"] ?? null) == true))) {
            // line 14
            yield "\t\t<div class=\"form_btn_regular\">
\t\t\t<input class=\"btn btn-primary form_btn_cancel\" type=\"button\" value=\"";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Button:Close"), "html", null, true);
            yield "\" data-dismiss=\"modal\" />
\t\t</div>
\t";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/object/mode_view.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  79 => 15,  76 => 14,  74 => 13,  71 => 12,  67 => 10,  65 => 9,  62 => 8,  59 => 7,  57 => 6,  50 => 5,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/object/mode_view.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/object/mode_view.html.twig");
    }
}
