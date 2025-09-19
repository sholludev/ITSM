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

/* itop-portal-base/portal/templates/bricks/object/mode_create.html.twig */
class __TwigTemplate_d2d78924ebc5fc93717b7f3ea7031ae9 extends Template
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
            'pFormAlerts' => [$this, 'block_pFormAlerts'],
            'pFormFields' => [$this, 'block_pFormFields'],
            'pFormButtons' => [$this, 'block_pFormButtons'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        yield "
";
        // line 4
        $context["tIsModal"] = (((array_key_exists("tIsModal", $context) && (($context["tIsModal"] ?? null) == true))) ? (true) : (false));
        // line 5
        $context["sFormId"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "id", [], "any", true, true, false, 5) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "id", [], "any", false, false, false, 5)))) ? (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "id", [], "any", false, false, false, 5)) : ("object_form"));
        // line 6
        $context["sFormIdSanitized"] = Twig\Extension\CoreExtension::replace(($context["sFormId"] ?? null), ["-" => ""]);
        // line 7
        $context["sFormDisplayModeClass"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "display_mode", [], "any", true, true, false, 7) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "display_mode", [], "any", false, false, false, 7)))) ? (("form_" . CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "display_mode", [], "any", false, false, false, 7))) : (""));
        // line 8
        $context["sFormObjectStateClass"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", true, true, false, 8) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", false, false, false, 8)))) ? (("form_object_state_" . CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", false, false, false, 8))) : (""));
        // line 9
        yield "
<form id=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
        yield "\" class=\"object-details ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormDisplayModeClass"] ?? null), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormObjectStateClass"] ?? null), "html", null, true);
        yield "\" method=\"POST\" action=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "renderer", [], "any", false, false, false, 10), "GetEndpoint", [], "method", false, false, false, 10);
        yield "\"
\t";
        // line 11
        if ((array_key_exists("sMode", $context) &&  !(null === ($context["sMode"] ?? null)))) {
            yield "data-form-mode=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sMode"] ?? null), "html", null, true);
            yield "\"";
        }
        // line 12
        yield "\t";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_class", [], "any", true, true, false, 12) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_class", [], "any", false, false, false, 12)))) {
            yield "data-object-class=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_class", [], "any", false, false, false, 12), "html", null, true);
            yield "\"";
        }
        // line 13
        yield "\t";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_id", [], "any", true, true, false, 13) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_id", [], "any", false, false, false, 13)))) {
            yield "data-object-id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_id", [], "any", false, false, false, 13), "html", null, true);
            yield "\"";
        }
        // line 14
        yield "\t";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", true, true, false, 14) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", false, false, false, 14)))) {
            yield "data-object-state=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "object_state", [], "any", false, false, false, 14), "html", null, true);
            yield "\"";
        }
        yield ">
\t<input type=\"hidden\" name=\"transaction_id\" value=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "transaction_id", [], "any", false, false, false, 15), "html", null, true);
        yield "\" />
\t<div class=\"form_alerts\">
\t\t";
        // line 17
        yield from $this->unwrap()->yieldBlock('pFormAlerts', $context, $blocks);
        // line 22
        yield "\t</div>
\t<div class=\"form_fields\">
\t\t";
        // line 24
        yield from $this->unwrap()->yieldBlock('pFormFields', $context, $blocks);
        // line 27
        yield "\t</div>
\t<div class=\"form_buttons\">
\t\t";
        // line 29
        yield from $this->unwrap()->yieldBlock('pFormButtons', $context, $blocks);
        // line 65
        yield "\t</div>
</form>

<script type=\"text/javascript\">
\t\$(document).ready(function(){
\t\tCombodoJsActivity.AddOngoingScript();

\t\t// Form field set declaration
\t\tvar oFieldSet_";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
        yield " = \$('#";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
        yield " > .form_fields').field_set(";
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "fieldset", [], "any", false, false, false, 73));
        yield ");
\t\t// Form handler declaration
\t\t\$('#";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
        yield "').portal_form_handler({
\t\t\tformmanager_class: \"";
        // line 76
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "formmanager_class", [], "any", false, false, false, 76), "js"), "html", null, true);
        yield "\",
\t\t\tformmanager_data: ";
        // line 77
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "formmanager_data", [], "any", false, false, false, 77));
        yield ",
\t\t\tfield_set: oFieldSet_";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
        yield ",
\t\t\tsubmit_btn_selector: \$('#";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
        yield "').parent().find('.form_btn_submit, .form_btn_transition'),
\t\t\tcancel_btn_selector: \$('#";
        // line 80
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
        yield "').parent().find('.form_btn_cancel'),
\t\t\tbase_url: \"";
        // line 81
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = ($context["app"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["combodo.absolute_url"] ?? null) : null), "html", null, true);
        yield "\",
\t\t\t";
        // line 82
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "submit_rule", [], "any", false, false, false, 82))) {
            yield "submit_rule: ";
            yield json_encode(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "submit_rule", [], "any", false, false, false, 82));
        }
        yield ",
\t\t\t";
        // line 83
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "cancel_rule", [], "any", false, false, false, 83))) {
            yield "cancel_rule: ";
            yield json_encode(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "cancel_rule", [], "any", false, false, false, 83));
        }
        yield ",
\t\t\tendpoint: \"";
        // line 84
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "renderer", [], "any", false, false, false, 84), "GetEndpoint", [], "method", false, false, false, 84);
        yield "\",
\t\t\tis_modal: ";
        // line 85
        if ((($context["tIsModal"] ?? null) == true)) {
            yield "true";
        } else {
            yield "false";
        }
        // line 86
        yield "\t\t});
\t\t
\t\t// Sticky buttons handler
\t\t";
        // line 89
        if ((($context["sMode"] ?? null) != "view")) {
            // line 90
            yield "\t\t\tif( \$('#";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield " .form_btn_regular button').length > 0 )
\t\t\t{
\t\t\t\t// Note : This pattern if to prevent performance issues
\t\t\t\t// - Cloning buttons
\t\t\t\tvar oNormalRegularButtons_";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield " = \$('#";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield " .form_btn_regular');
\t\t\t\tvar oStickyRegularButtons_";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield " = oNormalRegularButtons_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".clone(true, true);
\t\t\t\toStickyRegularButtons_";
            // line 96
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".addClass('sticky');
\t\t\t\tif(oStickyRegularButtons_";
            // line 97
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_submit span.glyphicon').length > 0)
\t\t\t\t{
\t\t\t\t\toStickyRegularButtons_";
            // line 99
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_submit').html( oStickyRegularButtons_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_submit span.glyphicon')[0].outerHTML );
\t\t\t\t}
\t\t\t\tif(oStickyRegularButtons_";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_cancel span.glyphicon').length > 0)
\t\t\t\t{
\t\t\t\t\toStickyRegularButtons_";
            // line 103
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_cancel').html( oStickyRegularButtons_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".find('.form_btn_cancel span.glyphicon')[0].outerHTML );
\t\t\t\t}

\t\t\t\t\$('#";
            // line 106
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield "').closest(";
            if ((($context["tIsModal"] ?? null) == true)) {
                yield "'.modal'";
            } else {
                yield "'#main-content'";
            }
            yield ").append(oStickyRegularButtons_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ");

\t\t\t\t// - Global timeout for any
\t\t\t\tvar oScrollTimeout;
\t\t\t\t// - Scroll handler
\t\t\t\tscrollHandler_";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield " = function () {
\t\t\t\t\tif(\$('#";
            // line 112
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield " .form_buttons').visible())
\t\t\t\t\t{
\t\t\t\t\t\toStickyRegularButtons_";
            // line 114
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".addClass('closed');
\t\t\t\t\t}
\t\t\t\t\telse
\t\t\t\t\t{
\t\t\t\t\t\toStickyRegularButtons_";
            // line 118
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".removeClass('closed');
\t\t\t\t\t}
\t\t\t\t};
\t\t\t\t// - Event binding for scroll
\t\t\t\t\$(";
            // line 122
            if ((($context["tIsModal"] ?? null) == true)) {
                yield "'.modal.in'";
            } else {
                yield "window";
            }
            yield ").off('scroll').on('scroll', function () {
\t\t\t\t\tif (oScrollTimeout) {
\t\t\t\t\t\t// Clear the timeout, if one is pending
\t\t\t\t\t\tclearTimeout(oScrollTimeout);
\t\t\t\t\t\toScrollTimeout = null;
\t\t\t\t\t}
\t\t\t\t\toScrollTimeout = setTimeout(scrollHandler_";
            // line 128
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ", 50);
\t\t\t\t});
\t\t\t\t// - Event binding for linkedset collapse
\t\t\t\t\$(";
            // line 131
            if ((($context["tIsModal"] ?? null) == true)) {
                yield "'.modal.in'";
            } else {
                yield "window";
            }
            yield ").off('shown.bs.collapse hidden.bs.collapse').on('shown.bs.collapse hidden.bs.collapse', function () {
\t\t\t\t\tscrollHandler_";
            // line 132
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield "();
\t\t\t\t});
\t\t\t\t// - Event binding for form building / updating
\t\t\t\t// Note : We do not want to 'off' the event or it will remove listeners from the widget
\t\t\t\toFieldSet_";
            // line 136
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".on('form_built', function(oEvent){
\t\t\t\t\tscrollHandler_";
            // line 137
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield "();
\t\t\t\t});
\t\t\t\t// - Initial test
\t\t\t\tsetTimeout(function(){ scrollHandler_";
            // line 140
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield "(); }, 400);

\t\t\t\t// Remove sticky button when closing modal
\t\t\t\t\$('#";
            // line 143
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield "').closest('.modal').on('hide.bs.modal', function () {
\t\t\t\t\toStickyRegularButtons_";
            // line 144
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormIdSanitized"] ?? null), "html", null, true);
            yield ".remove();
\t\t\t\t});
\t\t\t}
\t\t";
        }
        // line 148
        yield "\t\t
\t\t";
        // line 149
        if ((($context["tIsModal"] ?? null) == true)) {
            // line 150
            yield "\t\t\t// Scroll top (because sometimes when several modals have been opened)
\t\t\t\$('#";
            // line 151
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield "').closest('.modal').scrollTop(0);
\t\t\t\$('#";
            // line 152
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sFormId"] ?? null), "html", null, true);
            yield "').closest('.modal').find('.modal-footer').hide();
\t\t";
        }
        // line 154
        yield "
\t\tCombodoJsActivity.RemoveOngoingScript();
\t});
</script>";
        yield from [];
    }

    // line 17
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pFormAlerts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 18
        yield "\t\t\t<div class=\"alert alert-success\" role=\"alert\" style=\"display: none;\"></div>
\t\t\t<div class=\"alert alert-warning\" role=\"alert\" style=\"display: none;\"></div>
\t\t\t<div class=\"alert alert-error alert-danger\" role=\"alert\" style=\"display: none;\"></div>
\t\t";
        yield from [];
    }

    // line 24
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pFormFields(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 25
        yield "\t\t\t";
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "renderer", [], "any", false, false, false, 25), "GetBaseLayout", [], "method", false, false, false, 25);
        yield "
\t\t";
        yield from [];
    }

    // line 29
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pFormButtons(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 30
        yield "            ";
        // line 31
        yield "            ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", true, true, false, 31) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 31), "actions", [], "any", true, true, false, 31) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 31), "links", [], "any", true, true, false, 31)))) {
            // line 32
            yield "\t\t\t\t<div class=\"form_btn_misc\">
                    ";
            // line 33
            yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("plugins_buttons", "Combodo\\iTop\\Portal\\Controller\\ObjectController"), "itop-portal-base/portal/templates/bricks/object/mode_create.html.twig", 33)->unwrap()->yield(CoreExtension::merge($context, ["aButtons" => CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 33)]));
            // line 34
            yield "\t\t\t\t</div>
            ";
        }
        // line 36
        yield "\t\t\t";
        // line 37
        yield "\t\t\t";
        if (((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", true, true, false, 37) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 37), "transitions", [], "any", true, true, false, 37)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 37), "transitions", [], "any", false, false, false, 37)) > 0))) {
            // line 38
            yield "\t\t\t\t<div class=\"form_btn_transitions\">
\t\t\t\t";
            // line 39
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 39), "transitions", [], "any", false, false, false, 39));
            foreach ($context['_seq'] as $context["sStimulusCode"] => $context["sStimulusLabel"]) {
                // line 40
                yield "\t\t\t\t\t<button class=\"btn btn-primary form_btn_transition\" type=\"submit\" name=\"stimulus_code\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sStimulusCode"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sStimulusLabel"], "html", null, true);
                yield "</button>
\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['sStimulusCode'], $context['sStimulusLabel'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 42
            yield "\t\t\t\t</div>
\t\t\t";
        }
        // line 44
        yield "\t\t\t<div class=\"form_btn_regular\">
\t\t\t\t";
        // line 46
        yield "\t\t\t\t";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "editable_fields_count", [], "any", true, true, false, 46) && (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "editable_fields_count", [], "any", false, false, false, 46) > 0))) {
            // line 47
            yield "\t\t\t\t\t<button class=\"btn btn-default form_btn_cancel\" type=\"button\" value=\"cancel\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Button:Cancel"), "html", null, true);
            yield "\" data-dismiss=\"modal\">
\t\t\t\t\t\t<span class=\"glyphicon glyphicon-remove\"></span>
\t\t\t\t\t\t";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Button:Cancel"), "html", null, true);
            yield "
\t\t\t\t\t</button>
\t\t\t\t\t";
            // line 51
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, true, false, 51), "submit", [], "any", true, true, false, 51)) {
                // line 52
                yield "\t\t\t\t\t\t<button class=\"btn btn-primary form_btn_submit\" type=\"submit\" value=\"submit\" title=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 52), "submit", [], "any", false, false, false, 52), "label", [], "any", false, false, false, 52), "html", null, true);
                yield "\">
\t\t\t\t\t\t\t<span class=\"glyphicon glyphicon-ok\"></span>
\t\t\t\t\t\t\t";
                // line 54
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "buttons", [], "any", false, false, false, 54), "submit", [], "any", false, false, false, 54), "label", [], "any", false, false, false, 54), "html", null, true);
                yield "
\t\t\t\t\t\t</button>
\t\t\t\t\t";
            }
            // line 57
            yield "\t\t\t\t";
        } else {
            // line 58
            yield "\t\t\t\t\t";
            // line 59
            yield "\t\t\t\t\t";
            if (($context["tIsModal"] ?? null)) {
                // line 60
                yield "\t\t\t\t\t\t<input class=\"btn btn-default form_btn_cancel\" type=\"button\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Button:Close"), "html", null, true);
                yield "\" data-dismiss=\"modal\">
\t\t\t\t\t";
            }
            // line 62
            yield "\t\t\t\t";
        }
        // line 63
        yield "\t\t\t</div>
\t\t";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/object/mode_create.html.twig";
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
        return array (  497 => 63,  494 => 62,  488 => 60,  485 => 59,  483 => 58,  480 => 57,  474 => 54,  468 => 52,  466 => 51,  461 => 49,  455 => 47,  452 => 46,  449 => 44,  445 => 42,  434 => 40,  430 => 39,  427 => 38,  424 => 37,  422 => 36,  418 => 34,  416 => 33,  413 => 32,  410 => 31,  408 => 30,  401 => 29,  393 => 25,  386 => 24,  378 => 18,  371 => 17,  363 => 154,  358 => 152,  354 => 151,  351 => 150,  349 => 149,  346 => 148,  339 => 144,  335 => 143,  329 => 140,  323 => 137,  319 => 136,  312 => 132,  304 => 131,  298 => 128,  285 => 122,  278 => 118,  271 => 114,  266 => 112,  262 => 111,  246 => 106,  238 => 103,  233 => 101,  226 => 99,  221 => 97,  217 => 96,  211 => 95,  205 => 94,  197 => 90,  195 => 89,  190 => 86,  184 => 85,  180 => 84,  173 => 83,  166 => 82,  162 => 81,  158 => 80,  154 => 79,  150 => 78,  146 => 77,  142 => 76,  138 => 75,  129 => 73,  119 => 65,  117 => 29,  113 => 27,  111 => 24,  107 => 22,  105 => 17,  100 => 15,  91 => 14,  84 => 13,  77 => 12,  71 => 11,  61 => 10,  58 => 9,  56 => 8,  54 => 7,  52 => 6,  50 => 5,  48 => 4,  45 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/object/mode_create.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/object/mode_create.html.twig");
    }
}
