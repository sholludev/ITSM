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

/* itop-portal-base/portal/templates/bricks/manage/layout-table.html.twig */
class __TwigTemplate_3973fab6b8a2255e2c29143a3b1b78ec extends Template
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
            'pMainContentHolder' => [$this, 'block_pMainContentHolder'],
            'pPageLiveScripts' => [$this, 'block_pPageLiveScripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page", "Combodo\\iTop\\Portal\\Brick\\ManageBrick", ($context["oBrick"] ?? null)), "itop-portal-base/portal/templates/bricks/manage/layout-table.html.twig", 1);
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
        yield " page_manage_brick";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pMainContentHolder(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["aGroupingTabsValues"] ?? null)) > 1)) {
            // line 7
            yield "        <ul class=\"nav nav-pills grouping_tabs\">
            ";
            // line 8
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["aGroupingTabsValues"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["aGroupingTab"]) {
                // line 9
                yield "                <li";
                if ((array_key_exists("sGroupingTab", $context) && (($context["sGroupingTab"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "value", [], "any", false, false, false, 9)))) {
                    yield " class=\"active\"";
                }
                yield " data-id=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "value", [], "any", false, false, false, 9), "html", null, true);
                yield "\" data-label=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "label", [], "any", false, false, false, 9), "html", null, true);
                yield "\" data-item-count=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "count", [], "any", false, false, false, 9), "html", null, true);
                yield "\">
                    <a href=\"";
                // line 10
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 10), "generate", ["p_manage_brick_display_as", ["sBrickId" => ($context["sBrickId"] ?? null), "sDisplayMode" => ($context["sDisplayMode"] ?? null), "sGroupingTab" => CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "value", [], "any", false, false, false, 10)]], "method", false, false, false, 10), "html", null, true);
                yield "\"
                       id=\"btn_tab_for_";
                // line 11
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "value", [], "any", false, false, false, 11), "html", null, true);
                yield "\">
                        ";
                // line 12
                yield CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "label", [], "any", false, false, false, 12);
                yield "
                        ";
                // line 13
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["oBrick"] ?? null), "GetShowTabCounts", [], "method", false, false, false, 13)) {
                    // line 14
                    yield "                            <span class=\"badge\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["aGroupingTab"], "count", [], "any", false, false, false, 14);
                    yield "</span>
                        ";
                }
                // line 16
                yield "                    </a>
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['aGroupingTab'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 19
            yield "        </ul>
    ";
        }
        // line 21
        yield "    ";
        $context["iTableCount"] = 0;
        // line 22
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["aGroupingAreasData"] ?? null)) > 0)) {
            // line 23
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["aGroupingAreasData"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["aAreaData"]) {
                // line 24
                yield "            ";
                $context["iTableCount"] = (($context["iTableCount"] ?? null) + 1);
                // line 25
                yield "            <div class=\"panel panel-default\">
                <div class=\"panel-heading clearfix\">
                    <h3 class=\"panel-title\" style=\"float: left;\">";
                // line 27
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sTitle", [], "any", false, false, false, 27), "html", null, true);
                yield "</h3>
                    ";
                // line 28
                if (($context["bCanExport"] ?? null)) {
                    // line 29
                    yield "                        <a href=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 29), "generate", ["p_manage_brick_excel_export_start", ["sBrickId" => ($context["sBrickId"] ?? null), "sGroupingTab" => ($context["sGroupingTab"] ?? null), "sGroupingArea" => CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 29)]], "method", false, false, false, 29);
                    yield "\"
                           id=\"btn_export_excel_for_";
                    // line 30
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 30), "html", null, true);
                    yield "\"
                           data-toggle=\"modal\" data-target=\"#modal-for-all\">
                            <span class=\"fas fa-download fa-lg\" style=\"float: right;\"
                              data-tooltip-content=\"";
                    // line 33
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("ExcelExporter:ExportMenu"), "html", null, true);
                    yield "\"></span>
                        </a>
                    ";
                }
                // line 36
                yield "                </div>
                <div class=\"panel-body\">
                    <table id=\"table-";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 38), "html", null, true);
                yield "\" class=\"object-list table table-striped table-bordered responsive\" width=\"100%\"></table>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['aAreaData'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 42
            yield "    ";
        }
        // line 43
        yield "
    ";
        // line 44
        if ((($context["iTableCount"] ?? null) == 0)) {
            // line 45
            yield "        <div class=\"panel panel-default\">
            <div class=\"panel-body\">
                <h3 class=\"text-center\">";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Manage:Table:NoData"), "html", null, true);
            yield "</h3>
            </div>
        </div>
    ";
        }
        yield from [];
    }

    // line 53
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageLiveScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 54
        yield "    ";
        yield from $this->yieldParentBlock("pPageLiveScripts", $context, $blocks);
        yield "

    <script type=\"text/javascript\">
        var sDataLoading = '";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sDataLoading"] ?? null), "html", null, true);
        yield "';
        // Used for ajax throttling
        var iSearchThrottle = 300;
        var oKeyTimeout;
        var aKeyTimeoutFilteredKeys = [16, 17, 18, 19, 27, 33, 34, 35, 36, 37, 38, 39, 40]; // Shift, Ctrl, Alt, Pause, Esc, Page Up/Down, Home, End, Left/Up/Right/Down arrows

        var columnsProperties = {
            ";
        // line 64
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["aGroupingAreasData"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["aAreaData"]) {
            // line 65
            yield "                '";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 65), "html", null, true);
            yield "': ";
            yield json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "aColumnsDefinition", [], "any", false, false, false, 65));
            yield ",
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['aAreaData'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 67
        yield "        };
        var rawData = {
            ";
        // line 69
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["aGroupingAreasData"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["aAreaData"]) {
            // line 70
            yield "                '";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 70), "html", null, true);
            yield "': ";
            yield json_encode(CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "aItems", [], "any", false, false, false, 70));
            yield ",
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['aAreaData'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 72
        yield "        };

        // Show a loader inside the table
        var showTableLoader = function (oElem) {
            oElem.children('tbody').html('<tr><td class=\"datatables_overlay\" colspan=\"100\">' + \$('#page_overlay').html() + '</td></tr>');
        };
        // Columns definition for the table from the columnsProperties
        var getColumnsDefinition = function (tableName) {
            var tableProperties = columnsProperties[tableName];

            if (tableProperties === undefined && window.console) {
                console.log('Could not retrieve columns properties for table \"' + tableName + '\"');
                return false;
            }
            if (rawData[tableName] === undefined && window.console) {
                console.log('Could not retrieve data for table \"' + tableName + '\"');
                return false;
            }

            var columnsDefinition = [];

            for (key in tableProperties) {
                // Regular attribute columns
                if (key !== '_ui_extensions') {
                    columnsDefinition.push({
                        \"width\": \"auto\",
                        \"searchable\": true,
                        \"sortable\": true,
                        \"title\": tableProperties[key].title,
                        \"defaultContent\": \"\",
                        \"type\": \"html\",
                        \"data\": \"attributes.\" + key + \".attribute_code\",
                        \"render\": {
                        \t_: function (attribute_code, type, row) {
\t\t\t\t\t\t\t\tvar cellElem;
\t\t\t\t\t\t\t\tvar itemActions;
\t\t\t\t\t\t\t\tvar itemPrimaryAction;
\t\t\t\t\t\t\t\tvar metadataNames = ['object_class', 'object_id', 'attribute_code', 'attribute_type', 'value_raw'];

\t\t\t\t\t\t\t\t// Preparing action on the cell
\t\t\t\t\t\t\t\t// Note : For now we will use only one action, the secondary actions are therefore not implemented. Only the data structure is done.
\t\t\t\t\t\t\t\titemActions = row.attributes[attribute_code].actions;

\t\t\t\t\t\t\t\t// Preparing the cell data
\t\t\t\t\t\t\t\tcellElem = (itemActions.length > 0) ? \$('<a></a>') : \$('<span></span>');
\t\t\t\t\t\t\t\tfor(var sPropName in row.attributes[attribute_code])
\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\tvar propValue = row.attributes[attribute_code][sPropName];
\t\t\t\t\t\t\t\t\tif(sPropName === 'value_html')
\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\tcellElem.html(propValue);
\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\telse if(metadataNames.indexOf(sPropName) > -1)
\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\tcellElem.attr('data-'+sPropName.replace('_', '-'), propValue)
\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t\t// Building actions
\t\t\t\t\t\t\t\tif (itemActions.length > 0) {
\t\t\t\t\t\t\t\t\t// - Primary action
\t\t\t\t\t\t\t\t\titemPrimaryAction = itemActions[0];
\t\t\t\t\t\t\t\t\tswitch (itemPrimaryAction.type) {
\t\t\t\t\t\t\t\t\t\tcase '";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\ManageBrick::ENUM_ACTION_VIEW"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\t\turl = '";
        // line 136
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 136), "generate", ["p_object_view", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 136);
        yield "'.replace(/-objectClass-/, itemPrimaryAction.class).replace(/-objectId-/, itemPrimaryAction.id);
\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\tcase '";
        // line 138
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\ManageBrick::ENUM_ACTION_EDIT"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\t\turl = '";
        // line 139
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 139), "generate", ["p_object_edit", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 139);
        yield "'.replace(/-objectClass-/, itemPrimaryAction.class).replace(/-objectId-/, itemPrimaryAction.id);
\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\tdefault:
\t\t\t\t\t\t\t\t\t\t\turl = '#';
\t\t\t\t\t\t\t\t\t\t\t//console.log('Action \"'+itemPrimaryAction+'\" not implemented');
\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\tSetActionUrl(cellElem, url);
\t\t\t\t\t\t\t\t\tSetActionOpeningTarget(cellElem, itemPrimaryAction.opening_target);

\t\t\t\t\t\t\t\t\t// - Secondary actions
\t\t\t\t\t\t\t\t\t// Not done for now, only the data structure is ready in case we need it later
\t\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t\treturn cellElem.prop('outerHTML');
\t\t\t\t\t\t\t},
\t                        sort: function (attribute_code, type, row) {
\t\t                        return row.attributes[attribute_code].sort_value;
\t\t\t\t\t\t\t},
\t                        filter: function (attribute_code, type, row) {
                                // Check if the attribute and value_html exist
                                if (!row.attributes[attribute_code] || !row.attributes[attribute_code]['value_html']) {
                                    return '';
                                }

                                // Create a temporary div outside the DOM to filter out XSS
                                const tempDiv = document.createElement('div');
                                tempDiv.textContent = row.attributes[attribute_code]['value_html'];

                                return tempDiv.textContent;
                            },
\t\t\t\t\t\t},
                    });
                }
                // UI extensions buttons
                else {
                    columnsDefinition.push({
                        \"width\": \"auto\",
                        \"searchable\": false,
                        \"sortable\": (sDataLoading === '";
        // line 178
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL"), "html", null, true);
        yield "'),
                        \"title\": tableProperties[key].title,
                        \"defaultContent\": \"\",
                        \"type\": \"html\",
                        \"data\": \"attributes.\" + key + \".attribute_code\",
                        \"render\": function (attribute_code, type, row) {
                            var cellElem = \$('<div class=\"group-actions-wrapper\"></div>');
                            var actionsCount = row.actions.length;

                            // Adding menu wrapper in case there are several actions
                            var actionsElem = \$('<div></div>');
                            actionsElem.appendTo(cellElem);
                            if (actionsCount > 1) {
                                actionsElem.addClass('group-actions pull-right');

                                // Adding hamburger icon toggler
                                actionsElem.append(
                                    \$('<a class=\"glyphicon glyphicon-menu-hamburger\" data-toggle=\"collapse\" data-target=\"#item-actions-menu-' + row.id + '\"></a>')
                                );

                                // Adding sub menu
                                var actionsSSMenuElem = \$('<div id=\"item-actions-menu-' + row.id + '\" class=\"item-action-wrapper panel panel-default\"></div>')
                                    .appendTo(actionsElem);
                                var actionsSSMenuContainerElem = \$('<div class=\"panel-body\"></div>')
                                    .appendTo(actionsSSMenuElem);
                            }

                            // Adding actions
                            for (var i in row.actions) {
                                var actionDef = row.actions[i];
                                var actionElem = \$('<a></a>')
                                    .attr('href', actionDef.url)
                                    .append(\$('<span></span>').html(actionDef.label));

                                // Adding css classes to action
                                for (var j in actionDef.css_classes) {
                                    actionElem.addClass(actionDef.css_classes[j]);
                                }

                                // Performing specific treatment regarding the action type
                                if (actionDef.type === 'button') {
                                    // External files
                                    // Note: Not supported yet

                                    // On click callback
                                    actionElem.attr('onclick', actionDef.onclick);
                                }
                                else if (actionDef.type === 'link') {
                                    actionElem.attr('target', actionDef.target);
                                }

                                if (actionsCount > 1) {
                                    actionsSSMenuContainerElem.append(\$('<p></p>').append(actionElem));
                                }
                                else {
                                    actionsElem.append(actionElem);
                                }
                            }

                            return cellElem.prop('outerHTML');
                        }
                    });
                }
            }

            return columnsDefinition;
        };

        \$(document).ready(function () {
            ";
        // line 247
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["aGroupingAreasData"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["aAreaData"]) {
            // line 248
            yield "                ";
            $context["sAreaId"] = CoreExtension::getAttribute($this->env, $this->source, $context["aAreaData"], "sId", [], "any", false, false, false, 248);
            // line 249
            yield "
                showTableLoader(\$('#table-";
            // line 250
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield "'));
                var oTable";
            // line 251
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield " = \$('#table-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield "').DataTable({
                    \"language\": {
                        \"processing\": \"";
            // line 253
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Processing"), "html", null, true);
            yield "\",
                        \"search\": \"";
            // line 254
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Search"), "html", null, true);
            yield "\",
                        \"lengthMenu\": \"";
            // line 255
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:LengthMenu"), "html", null, true);
            yield "\",
                        \"zeroRecords\": \"";
            // line 256
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:ZeroRecords"), "html", null, true);
            yield "\",
                        \"info\": \"";
            // line 257
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Info"), "html", null, true);
            yield "\",
                        \"infoEmpty\": \"";
            // line 258
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:InfoEmpty"), "html", null, true);
            yield "\",
                        \"infoFiltered\": \"(";
            // line 259
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:InfoFiltered"), "html", null, true);
            yield ")\",
                        \"emptyTable\": \"";
            // line 260
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:EmptyTable"), "html", null, true);
            yield "\",
                        \"paginate\": {
                            \"first\": \"";
            // line 262
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:First"), "html", null, true);
            yield "\",
                            \"previous\": \"";
            // line 263
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Previous"), "html", null, true);
            yield "\",
                            \"next\": \"";
            // line 264
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Next"), "html", null, true);
            yield "\",
                            \"last\": \"";
            // line 265
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Last"), "html", null, true);
            yield "\"
                        },
                        \"aria\": {
                            \"sortAscending\": \": ";
            // line 268
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Sort:Ascending"), "html", null, true);
            yield "\",
                            \"sortDescending\": \": ";
            // line 269
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Sort:Descending"), "html", null, true);
            yield "\"
                        }
                    },
                    \"lengthMenu\": [[10, 20, 50, -1], [10, 20, 50, \"";
            // line 272
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:DisplayLength:All"), "html", null, true);
            yield "\"]],
                    \"displayLength\": ";
            // line 273
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["iDefaultListLength"] ?? null), "html", null, true);
            yield ",
                    \"dom\": '<\"row\"<\"col-sm-6\"l><\"col-sm-6\"<f><\"visible-xs\"p>>>t<\"row\"<\"col-sm-6\"i><\"col-sm-6\"p>>',
                    \"columns\": getColumnsDefinition('";
            // line 275
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield "'),
                    \"order\": [],
                    \"rowCallback\": function (oRow, oData) {
                        if (oData.highlight_class !== undefined) {
                            var sHighlightClass = oData.highlight_class;
                            var sBSHiglightClass = '';

                            // Adding classic iTop class
                            \$(oRow).addClass(sHighlightClass);
                            // Adding mapped BS class
                            if (sHighlightClass === '";
            // line 285
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("HILIGHT_CLASS_CRITICAL"), "html", null, true);
            yield "') {
                                sBSHiglightClass = 'danger';
                            }
                            else if (sHighlightClass === '";
            // line 288
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("HILIGHT_CLASS_WARNING"), "html", null, true);
            yield "') {
                                sBSHiglightClass = 'warning';
                            }
                            else if (sHighlightClass === '";
            // line 291
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("HILIGHT_CLASS_OK"), "html", null, true);
            yield "') {
                                sBSHiglightClass = 'success';
                            }
                            \$(oRow).addClass(sBSHiglightClass);
                        }
                    },
                    \"drawCallback\": function (settings) {
                        // Hiding pagination if only one page
                        if (\$(this).closest('.dataTables_wrapper').find('.dataTables_paginate:last .paginate_button:not(.previous):not(.next)').length < 2) {
                            \$(this).closest('.dataTables_wrapper').find('.dataTables_paginate, .dataTables_info').hide();
                        }
                        else {
                            \$(this).closest('.dataTables_wrapper').find('.dataTables_paginate, .dataTables_info').show();
                        }
                    },
                    ";
            // line 306
            if ((($context["sDataLoading"] ?? null) == Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL"))) {
                // line 307
                yield "                        \"data\": rawData['";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
                yield "'],
                    ";
            } else {
                // line 309
                yield "                    \"processing\": true,
                    \"serverSide\": true,
                    ";
                // line 312
                yield "                    \"ajax\": {
                        \"url\": \"";
                // line 313
                yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 313), "generate", ["p_manage_brick_lazy", ["sBrickId" => ($context["sBrickId"] ?? null), "sGroupingTab" => ($context["sGroupingTab"] ?? null), "sGroupingArea" => ($context["sAreaId"] ?? null)]], "method", false, false, false, 313);
                yield "\",
                        \"data\": function (d) {
                            d.iPageNumber = Math.floor(d.start / d.length) + 1;
                            d.iListLength = d.length;

                            // Prepare sort params (formatting them for direct use by DBObjectSet)
                            d.aSortParams = {};
                            for (var iSortIdx in d.order) {
                                /* oSortedColumnData {column: index, dir: 'asc'|'desc'} */
                                var oSortedColumnData = d.order[iSortIdx];
                                /* sSortedColumnId (eg. 'attributes.ATT_CODE.attribute_code') */
                                var sSortedColumnId = d.columns[oSortedColumnData.column].data;

                                // Make proper attribute alias for OQL from column ID
                                sSortedColumnId = sSortedColumnId.replace(/^attributes\\./, '').replace(/\\.attribute_code\$/, '');

                                d.aSortParams[sSortedColumnId] = (oSortedColumnData.dir === 'asc');
                            }

                            ";
                // line 332
                if ( !(null === ($context["sSearchValue"] ?? null))) {
                    // line 333
                    yield "                            // Sets default filter value
                            if (d.draw === 1) {
                                \$('#table-";
                    // line 335
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
                    yield "_filter input').val('";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sSearchValue"] ?? null), "html", null, true);
                    yield "');
                                d.search.value = \$('#table-";
                    // line 336
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
                    yield "_filter input').val();
                            }
                            ";
                }
                // line 339
                yield "                            if (d.search.value) {
                                d.sSearchValue = d.search.value;
                            }
                        }
                    }
                    ";
            }
            // line 345
            yield "                });

                // Overrides filter input to apply throttle. Otherwise, an ajax request is send each time a key is pressed
                // Also removes accents from search string
                // Note : The '.off()' call is to unbind event from DataTables that where triggered before we could intercept anything
                \$('#table-";
            // line 350
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield "_filter input').off().on('keyup', function () {
                    var me = this;

                    clearTimeout(oKeyTimeout);
                    oKeyTimeout = setTimeout(function () {
                        oTable";
            // line 355
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield ".search(me.value.latinise()).draw();
                    }, iSearchThrottle);
                });// Shows a loader in the table when processing
                \$('#table-";
            // line 358
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sAreaId"] ?? null), "html", null, true);
            yield "').on('processing.dt', function (event, settings, processing) {
                if (processing === true) {
                    showTableLoader(\$(this));
                }
            });
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['aAreaData'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 364
        yield "
            // Auto collapse item actions popup
            \$('body').on('click', function () {
                \$('table .item-action-wrapper.collapse.in').collapse('hide');
            });
        });
    </script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/manage/layout-table.html.twig";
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
        return array (  683 => 364,  671 => 358,  665 => 355,  657 => 350,  650 => 345,  642 => 339,  636 => 336,  630 => 335,  626 => 333,  624 => 332,  602 => 313,  599 => 312,  595 => 309,  589 => 307,  587 => 306,  569 => 291,  563 => 288,  557 => 285,  544 => 275,  539 => 273,  535 => 272,  529 => 269,  525 => 268,  519 => 265,  515 => 264,  511 => 263,  507 => 262,  502 => 260,  498 => 259,  494 => 258,  490 => 257,  486 => 256,  482 => 255,  478 => 254,  474 => 253,  467 => 251,  463 => 250,  460 => 249,  457 => 248,  453 => 247,  381 => 178,  339 => 139,  335 => 138,  330 => 136,  326 => 135,  261 => 72,  250 => 70,  246 => 69,  242 => 67,  231 => 65,  227 => 64,  217 => 57,  210 => 54,  203 => 53,  193 => 47,  189 => 45,  187 => 44,  184 => 43,  181 => 42,  171 => 38,  167 => 36,  161 => 33,  155 => 30,  150 => 29,  148 => 28,  144 => 27,  140 => 25,  137 => 24,  132 => 23,  129 => 22,  126 => 21,  122 => 19,  114 => 16,  108 => 14,  106 => 13,  102 => 12,  98 => 11,  94 => 10,  81 => 9,  77 => 8,  74 => 7,  71 => 6,  64 => 5,  52 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/manage/layout-table.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/manage/layout-table.html.twig");
    }
}
