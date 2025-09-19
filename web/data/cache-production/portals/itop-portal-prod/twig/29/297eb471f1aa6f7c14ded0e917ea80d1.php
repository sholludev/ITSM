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

/* itop-portal-base/portal/templates/bricks/object/plugins_buttons.html.twig */
class __TwigTemplate_3053c7188496e333d1dd5631bc0b0445 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        $context["iLinkButtonsCount"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "links", [], "any", true, true, false, 1)) ? (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "links", [], "any", false, false, false, 1))) : (0));
        // line 2
        $context["iActionButtonsCount"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "actions", [], "any", true, true, false, 2)) ? (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "actions", [], "any", false, false, false, 2))) : (0));
        // line 3
        $context["iButtonsCount"] = (($context["iLinkButtonsCount"] ?? null) + ($context["iActionButtonsCount"] ?? null));
        // line 4
        $context["iButtonsGroupThreshold"] = 2;
        // line 5
        $context["bGroupButtons"] = (((($context["iButtonsCount"] ?? null) > ($context["iButtonsGroupThreshold"] ?? null))) ? (true) : (false));
        // line 6
        yield "
";
        // line 7
        $context["sButtonCssClasses"] = ((($context["bGroupButtons"] ?? null)) ? ("") : ("btn btn-default"));
        // line 8
        $context["aJSFiles"] = [];
        // line 9
        yield "
";
        // line 10
        if ((($context["bGroupButtons"] ?? null) == true)) {
            // line 11
            yield "\t<div class=\"dropup\">
\t\t<button class=\"btn btn-default dropdown-toggle\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("UI:Menu:OtherActions"), "html", null, true);
            yield "
\t\t\t<span class=\"caret\"></span>
\t\t</button>
\t\t<ul class=\"dropdown-menu\">
";
        }
        // line 18
        yield "
\t";
        // line 20
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "actions", [], "any", true, true, false, 20)) {
            // line 21
            yield "\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "actions", [], "any", false, false, false, 21));
            foreach ($context['_seq'] as $context["_key"] => $context["aButton"]) {
                // line 22
                yield "\t\t\t";
                // line 23
                yield "\t\t\t";
                if ((($context["bGroupButtons"] ?? null) == true)) {
                    // line 24
                    yield "\t\t\t\t<li>
\t\t\t";
                }
                // line 26
                yield "\t\t\t<a class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sButtonCssClasses"] ?? null), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "css_classes", [], "any", false, false, false, 26), " "), "html", null, true);
                yield "\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "url", [], "any", false, false, false, 26), "html", null, true);
                yield "\" onclick=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "onclick", [], "any", false, false, false, 26), "html", null, true);
                yield "\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "label", [], "any", false, false, false, 26);
                yield "</a>
\t\t\t";
                // line 27
                if ((($context["bGroupButtons"] ?? null) == true)) {
                    // line 28
                    yield "\t\t\t\t</li>
\t\t\t";
                }
                // line 30
                yield "\t\t\t";
                // line 31
                yield "\t\t\t";
                $context["aJSFiles"] = Twig\Extension\CoreExtension::merge(($context["aJSFiles"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "js_files", [], "any", false, false, false, 31));
                // line 32
                yield "\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['aButton'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 33
            yield "\t";
        }
        // line 34
        yield "\t";
        // line 35
        yield "\t";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "links", [], "any", true, true, false, 35)) {
            // line 36
            yield "\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["aButtons"] ?? null), "links", [], "any", false, false, false, 36));
            foreach ($context['_seq'] as $context["_key"] => $context["aButton"]) {
                // line 37
                yield "            ";
                if ((($context["bGroupButtons"] ?? null) == true)) {
                    // line 38
                    yield "\t\t\t\t<li>
\t\t\t";
                }
                // line 40
                yield "\t\t\t<a class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sButtonCssClasses"] ?? null), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "css_classes", [], "any", false, false, false, 40), " "), "html", null, true);
                yield "\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "url", [], "any", false, false, false, 40), "html", null, true);
                yield "\" target=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "target", [], "any", false, false, false, 40), "html", null, true);
                yield "\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["aButton"], "label", [], "any", false, false, false, 40);
                yield "</a>
            ";
                // line 41
                if ((($context["bGroupButtons"] ?? null) == true)) {
                    // line 42
                    yield "\t\t\t\t</li>
            ";
                }
                // line 44
                yield "\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['aButton'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 45
            yield "\t";
        }
        // line 46
        yield "
";
        // line 47
        if ((($context["bGroupButtons"] ?? null) == true)) {
            // line 48
            yield "\t\t</ul>
\t</div>
";
        }
        // line 51
        yield "
";
        // line 53
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["aJSFiles"] ?? null)) > 0)) {
            // line 54
            yield "\t<script type=\"text/javascript\">
\t\t";
            // line 55
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["aJSFiles"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["sJSFile"]) {
                // line 56
                yield "\t\tconsole.log('loading ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sJSFile"], "html", null, true);
                yield "');
\t\t\t\$.getScript('";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sJSFile"], "html", null, true);
                yield "');
\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sJSFile'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 59
            yield "\t</script>
";
        }
        // line 61
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/object/plugins_buttons.html.twig";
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
        return array (  213 => 61,  209 => 59,  201 => 57,  196 => 56,  192 => 55,  189 => 54,  187 => 53,  184 => 51,  179 => 48,  177 => 47,  174 => 46,  171 => 45,  165 => 44,  161 => 42,  159 => 41,  146 => 40,  142 => 38,  139 => 37,  134 => 36,  131 => 35,  129 => 34,  126 => 33,  120 => 32,  117 => 31,  115 => 30,  111 => 28,  109 => 27,  96 => 26,  92 => 24,  89 => 23,  87 => 22,  82 => 21,  79 => 20,  76 => 18,  68 => 13,  64 => 11,  62 => 10,  59 => 9,  57 => 8,  55 => 7,  52 => 6,  50 => 5,  48 => 4,  46 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/object/plugins_buttons.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/object/plugins_buttons.html.twig");
    }
}
