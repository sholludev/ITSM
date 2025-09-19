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

/* itop-portal-base/portal/templates/bricks/layout.html.twig */
class __TwigTemplate_e85a7709af4148860de7927ae6a15a4e extends Template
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
            'pPageTitle' => [$this, 'block_pPageTitle'],
            'pPageBodyClass' => [$this, 'block_pPageBodyClass'],
            'pMainHeader' => [$this, 'block_pMainHeader'],
            'pMainHeaderTitle' => [$this, 'block_pMainHeaderTitle'],
            'pMainHeaderSubtitle' => [$this, 'block_pMainHeaderSubtitle'],
            'pMainHeaderActions' => [$this, 'block_pMainHeaderActions'],
            'pMainContent' => [$this, 'block_pMainContent'],
            'pMainContentHolder' => [$this, 'block_pMainContentHolder'],
            'pPageLiveScriptHelpers' => [$this, 'block_pPageLiveScriptHelpers'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page"), "itop-portal-base/portal/templates/bricks/layout.html.twig", 1);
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
    public function block_pPageTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "\t";
        // line 5
        yield "\t";
        if (((array_key_exists("oBrick", $context) &&  !(null === ($context["oBrick"] ?? null))) && (CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetTitle", [], "method", false, false, false, 5) != ""))) {
            // line 6
            yield "\t\t";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetTitle", [], "method", false, false, false, 6)), "html", null, true);
            yield " - ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("ITOP_APPLICATION_SHORT"), "html", null, true);
            yield "
\t";
        } else {
            // line 8
            yield "\t\t";
            yield from $this->yieldParentBlock("pPageTitle", $context, $blocks);
            yield "
\t";
        }
        yield from [];
    }

    // line 12
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageBodyClass(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->yieldParentBlock("pPageBodyClass", $context, $blocks);
        yield " ";
        if ((array_key_exists("oBrick", $context) &&  !(null === ($context["oBrick"] ?? null)))) {
            yield "page_brick_of_id_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetId", [], "method", false, false, false, 12), "html", null, true);
        }
        yield from [];
    }

    // line 14
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 15
        yield "\t<div class=\"col-xs-12\">
\t\t<div id=\"main-header-title\">
\t\t\t<h2>
\t\t\t\t";
        // line 18
        yield from $this->unwrap()->yieldBlock('pMainHeaderTitle', $context, $blocks);
        // line 19
        yield "\t\t\t\t";
        yield from $this->unwrap()->yieldBlock('pMainHeaderSubtitle', $context, $blocks);
        // line 24
        yield "\t\t\t</h2>
\t\t</div>
\t\t<div id=\"main-header-actions\">
\t\t\t";
        // line 27
        yield from $this->unwrap()->yieldBlock('pMainHeaderActions', $context, $blocks);
        // line 29
        yield "\t\t</div>
\t</div>
";
        yield from [];
    }

    // line 18
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderSubtitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 20
        yield "\t\t\t\t\t";
        if ((array_key_exists("sBrickSubtitle", $context) &&  !(null === ($context["sBrickSubtitle"] ?? null)))) {
            // line 21
            yield "\t\t\t\t\t\t<small class=\"subtitle\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sBrickSubtitle"] ?? null), "html", null, true);
            yield "</small>
\t\t\t\t\t";
        }
        // line 23
        yield "\t\t\t\t";
        yield from [];
    }

    // line 27
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainHeaderActions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 28
        yield "\t\t\t";
        yield from [];
    }

    // line 33
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 34
        yield "<div class=\"col-xs-12\">
\t";
        // line 35
        yield from $this->unwrap()->yieldBlock('pMainContentHolder', $context, $blocks);
        // line 37
        yield "</div>
";
        yield from [];
    }

    // line 35
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainContentHolder(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 36
        yield "\t";
        yield from [];
    }

    // line 40
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageLiveScriptHelpers(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 41
        yield "    ";
        yield from $this->yieldParentBlock("pPageLiveScriptHelpers", $context, $blocks);
        yield "

\t// Helpers used for brick's opening target
\tvar SetActionUrl = function(oElem, sUrl)
\t{
\t\toElem.attr('href', sUrl);
\t};
\tvar SetActionOpeningTarget = function(oElem, sMode)
\t{
\t\tif(sMode === '";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\PortalBrick::ENUM_OPENING_TARGET_MODAL"), "html", null, true);
        yield "')
\t\t{
\t\t\toElem.attr('data-toggle', 'modal').attr('data-target', '#modal-for-all');
\t\t}
\t\telse if(sMode === '";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\PortalBrick::ENUM_OPENING_TARGET_SELF"), "html", null, true);
        yield "')
\t\t{
\t\t\toElem.attr('target', '_self');
\t\t}
\t\telse if(sMode === '";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\PortalBrick::ENUM_OPENING_TARGET_NEW"), "html", null, true);
        yield "')
\t\t{
\t\t\toElem.attr('target', '_blank');
\t\t}
\t};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/layout.html.twig";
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
        return array (  241 => 58,  234 => 54,  227 => 50,  214 => 41,  207 => 40,  202 => 36,  195 => 35,  189 => 37,  187 => 35,  184 => 34,  177 => 33,  172 => 28,  165 => 27,  160 => 23,  154 => 21,  151 => 20,  144 => 19,  134 => 18,  127 => 29,  125 => 27,  120 => 24,  117 => 19,  115 => 18,  110 => 15,  103 => 14,  87 => 12,  78 => 8,  70 => 6,  67 => 5,  65 => 4,  58 => 3,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/layout.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/layout.html.twig");
    }
}
