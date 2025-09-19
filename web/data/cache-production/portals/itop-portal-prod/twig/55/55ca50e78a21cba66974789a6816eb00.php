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

/* itop-portal-base/portal/templates/bricks/browse/layout.html.twig */
class __TwigTemplate_0dff4e25b577ed29d30e7304415ecee0 extends Template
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
            'pPageBodyClass' => [$this, 'block_pPageBodyClass'],
            'pPageReadyScripts' => [$this, 'block_pPageReadyScripts'],
            'pMainHeaderTitle' => [$this, 'block_pMainHeaderTitle'],
            'pMainHeaderActions' => [$this, 'block_pMainHeaderActions'],
            'pMainContentHolder' => [$this, 'block_pMainContentHolder'],
            'bBrowseMainContent' => [$this, 'block_bBrowseMainContent'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page", "Combodo\\iTop\\Portal\\Brick\\AbstractBrick"), "itop-portal-base/portal/templates/bricks/browse/layout.html.twig", 1);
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
    public function block_pPageBodyClass(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->yieldParentBlock("pPageBodyClass", $context, $blocks);
        yield " page_browse_brick page_browse_brick_as_";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sBrowseMode"] ?? null), "html", null, true);
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageReadyScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    ";
        yield from $this->yieldParentBlock("pPageReadyScripts", $context, $blocks);
        yield "
    ";
        // line 7
        yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("tagset_clic_handler_js"), "itop-portal-base/portal/templates/bricks/browse/layout.html.twig", 7)->unwrap()->yield($context);
        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 12
        yield "\t";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetTitle", [], "method", false, false, false, 12)), "html", null, true);
        yield "
";
        yield from [];
    }

    // line 15
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderActions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 16
        yield "\t";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["aBrowseButtons"] ?? null)) > 1)) {
            // line 17
            yield "\t\t<div class=\"btn-group ";
            yield " btn_group_explicit\">
\t\t\t";
            // line 18
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["aBrowseButtons"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["sBrowseButton"]) {
                // line 19
                yield "\t\t\t<a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 19), "generate", ["p_browse_brick_mode", ["sBrickId" => ($context["sBrickId"] ?? null), "sBrowseMode" => $context["sBrowseButton"]]], "method", false, false, false, 19), "html", null, true);
                yield "\" class=\"btn btn-default ";
                if ((($context["sBrowseMode"] ?? null) == $context["sBrowseButton"])) {
                    yield "active";
                }
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()(("Brick:Portal:Browse:Mode:" . Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $context["sBrowseButton"]))), "html", null, true);
                yield "</a>
\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sBrowseButton'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 21
            yield "\t\t</div>
\t";
        }
        yield from [];
    }

    // line 25
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainContentHolder(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 26
        yield "\t";
        if (((($context["iItemsCount"] ?? null) > 0) ||  !(null === ($context["sSearchValue"] ?? null)))) {
            // line 27
            yield "\t\t<div class=\"panel panel-default\">
\t\t\t";
            // line 28
            yield from $this->unwrap()->yieldBlock('bBrowseMainContent', $context, $blocks);
            // line 30
            yield "\t\t</div>
\t";
        } else {
            // line 32
            yield "\t\t<div class=\"panel panel-default\">
\t\t\t<div class=\"panel-body\">
\t\t\t\t<h3 class=\"text-center\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Browse:Filter:NoData"), "html", null, true);
            yield "</h3>
\t\t\t</div>
\t\t</div>
\t";
        }
        yield from [];
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_bBrowseMainContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 29
        yield "\t\t\t";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/browse/layout.html.twig";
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
        return array (  180 => 29,  173 => 28,  163 => 34,  159 => 32,  155 => 30,  153 => 28,  150 => 27,  147 => 26,  140 => 25,  133 => 21,  118 => 19,  114 => 18,  110 => 17,  107 => 16,  100 => 15,  92 => 12,  85 => 11,  80 => 7,  75 => 6,  68 => 5,  55 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/browse/layout.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/browse/layout.html.twig");
    }
}
