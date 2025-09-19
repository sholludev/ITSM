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

/* itop-portal-base/portal/templates/modal/layout.html.twig */
class __TwigTemplate_b1a9523fb947dd32f1e567c85de16123 extends Template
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

        $this->parent = false;

        $this->blocks = [
            'pModalContent' => [$this, 'block_pModalContent'],
            'pModalTitle' => [$this, 'block_pModalTitle'],
            'pModalBody' => [$this, 'block_pModalBody'],
            'pModalFooter' => [$this, 'block_pModalFooter'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        yield from $this->unwrap()->yieldBlock('pModalContent', $context, $blocks);
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pModalContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "\t<div class=\"modal-header\">
\t\t<button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">×</button>
\t\t<h4 class=\"modal-title\">";
        // line 6
        yield from $this->unwrap()->yieldBlock('pModalTitle', $context, $blocks);
        yield "</h4>
\t</div>
\t<div class=\"modal-body\">";
        // line 8
        yield from $this->unwrap()->yieldBlock('pModalBody', $context, $blocks);
        yield "</div>
\t<div class=\"modal-footer\">
\t\t";
        // line 10
        yield from $this->unwrap()->yieldBlock('pModalFooter', $context, $blocks);
        // line 13
        yield "\t</div>
";
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pModalTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pModalBody(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pModalFooter(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 11
        yield "\t\t\t<button type=\"button\" class=\"btn btn-default\" data-dismiss=\"modal\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:ButtonClose"), "html", null, true);
        yield "</button>
\t\t";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/modal/layout.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  106 => 11,  99 => 10,  89 => 8,  79 => 6,  73 => 13,  71 => 10,  66 => 8,  61 => 6,  57 => 4,  46 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/modal/layout.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/modal/layout.html.twig");
    }
}
