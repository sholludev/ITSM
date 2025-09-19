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

/* itop-portal-base/portal/templates/bricks/manage/layout.html.twig */
class __TwigTemplate_a9446f94a6f93062a526a5618a130122 extends Template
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
            'pMainHeaderTitle' => [$this, 'block_pMainHeaderTitle'],
            'pMainHeaderActions' => [$this, 'block_pMainHeaderActions'],
            'pPageReadyScripts' => [$this, 'block_pPageReadyScripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page", "Combodo\\iTop\\Portal\\Brick\\AbstractBrick"), "itop-portal-base/portal/templates/bricks/manage/layout.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetTitle", [], "method", false, false, false, 3)), "html", null, true);
        yield " ";
        if ((($context["iCount"] ?? null) >= 0)) {
            yield " (";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["iCount"] ?? null), "html", null, true);
            yield ")";
        }
        yield " ";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderActions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetAvailablesDisplayModes", [], "any", false, false, false, 6)) > 1)) {
            // line 7
            yield "\t\t<div class=\"btn-group btn_group_explicit\">
            ";
            // line 8
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetAvailablesDisplayModes", [], "any", false, false, false, 8));
            foreach ($context['_seq'] as $context["_key"] => $context["sDisplay"]) {
                // line 9
                yield "\t\t\t\t<a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 9), "generate", ["p_manage_brick_display_as", ["sBrickId" => ($context["sBrickId"] ?? null), "sDisplayMode" => $context["sDisplay"]]], "method", false, false, false, 9), "html", null, true);
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "combodo.portal.instance.routes", [], "array", false, true, false, 9), CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetRouteName", [], "any", false, false, false, 9), [], "array", false, true, false, 9), "hash", [], "array", true, true, false, 9)) {
                    yield "#";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = (($_v1 = (($_v2 = ($context["app"] ?? null)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2["combodo.portal.instance.routes"] ?? null) : null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetRouteName", [], "any", false, false, false, 9)] ?? null) : null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["hash"] ?? null) : null), "html", null, true);
                }
                yield "\"
\t\t\t\t   id=\"btn_tab_for_";
                // line 10
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sDisplay"], "html", null, true);
                yield "\"
\t\t\t\t   class=\"btn btn-default ";
                // line 11
                if (($context["sDisplay"] == ($context["sDisplayMode"] ?? null))) {
                    yield "active";
                }
                yield "\">
                    ";
                // line 12
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()(("Brick:Portal:Manage:DisplayMode:" . $context["sDisplay"])), "html", null, true);
                yield "
\t\t\t\t</a>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sDisplay'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 15
            yield "\t\t</div>
    ";
        }
        yield from [];
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageReadyScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 20
        yield "    ";
        yield from $this->yieldParentBlock("pPageReadyScripts", $context, $blocks);
        yield "
    ";
        // line 21
        yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("tagset_clic_handler_js"), "itop-portal-base/portal/templates/bricks/manage/layout.html.twig", 21)->unwrap()->yield($context);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/manage/layout.html.twig";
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
        return array (  134 => 21,  129 => 20,  122 => 19,  115 => 15,  106 => 12,  100 => 11,  96 => 10,  87 => 9,  83 => 8,  80 => 7,  77 => 6,  70 => 5,  52 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/manage/layout.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/manage/layout.html.twig");
    }
}
