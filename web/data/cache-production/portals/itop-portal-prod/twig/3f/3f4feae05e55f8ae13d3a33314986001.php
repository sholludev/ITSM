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

/* itop-portal-base/portal/templates/bricks/object/modal.html.twig */
class __TwigTemplate_80c4f259790ce064991acac61b10ff56 extends Template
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
            'pModalTitle' => [$this, 'block_pModalTitle'],
            'pModalBody' => [$this, 'block_pModalBody'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("modal"), "itop-portal-base/portal/templates/bricks/object/modal.html.twig", 1);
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
    public function block_pModalTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title_clipboard_text", [], "any", true, true, false, 4)) {
            // line 5
            yield "\t\t<i class=\"url-to-clipboard url-to-clipboard-icon fas fa-link fa-xs\" 
\t\t   data-clipboard-text=\"";
            // line 6
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title_clipboard_text", [], "any", false, false, false, 6), "html", null, true);
            yield "\"
          data-toggle=\"tooltip\"
\t\t   data-tooltip-content=\"";
            // line 8
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Object:Copy:Tooltip"), "html", null, true);
            yield "\"
           data-tooltip-html-enabled=\"true\"
\t\t   data-copied-title=\"";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Object:Copy:CopiedTooltip"), "html", null, true);
            yield "\"
\t\t   data-copied-icon=\"fas fa-check\">
\t\t</i>
\t";
        }
        // line 14
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title", [], "any", true, true, false, 14)) {
            // line 15
            yield "\t\t";
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title", [], "any", false, false, false, 15);
            yield "
\t";
        }
        yield from [];
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pModalBody(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 20
        yield "    ";
        yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate(($context["sMode"] ?? null), "Combodo\\iTop\\Portal\\Controller\\ObjectController"), "itop-portal-base/portal/templates/bricks/object/modal.html.twig", 20)->unwrap()->yield(CoreExtension::merge($context, ["tIsModal" => true]));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/object/modal.html.twig";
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
        return array (  100 => 20,  93 => 19,  84 => 15,  81 => 14,  74 => 10,  69 => 8,  64 => 6,  61 => 5,  58 => 4,  51 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/object/modal.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/object/modal.html.twig");
    }
}
