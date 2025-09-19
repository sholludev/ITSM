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

/* itop-portal-base/portal/templates/bricks/browse/mode_list.html.twig */
class __TwigTemplate_1fb78939e55d0178d2da988c8a5d5ecd extends Template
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
            'bBrowseMainContent' => [$this, 'block_bBrowseMainContent'],
            'pPageLiveScripts' => [$this, 'block_pPageLiveScripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page", "Combodo\\iTop\\Portal\\Brick\\BrowseBrick", ($context["oBrick"] ?? null)), "itop-portal-base/portal/templates/bricks/browse/mode_list.html.twig", 1);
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
    public function block_bBrowseMainContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "\t<table id=\"brick-content-table\" class=\"object-list table table-striped table-bordered responsive\" cellspacing=\"0\" width=\"100%\">
\t\t<tbody>
\t\t</tbody>
\t</table>
";
        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageLiveScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 11
        yield "\t";
        yield from $this->yieldParentBlock("pPageLiveScripts", $context, $blocks);
        yield "

    <script type=\"text/javascript\">
\t\tvar sBrowseMode = '";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sBrowseMode"] ?? null), "html", null, true);
        yield "';
\t\tvar sDataLoading = '";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sDataLoading"] ?? null), "html", null, true);
        yield "';
\t\tvar oLevelsProperties = ";
        // line 16
        yield ($context["aLevelsProperties"] ?? null);
        yield ";
\t\tvar oRawDatas = ";
        // line 17
        yield ($context["aItems"] ?? null);
        yield ";
\t\tvar oTable;
\t\t// Used for ajax throttling
\t\tvar iSearchThrottle = 600;
\t\tvar oKeyTimeout;
\t\tvar aKeyTimeoutFilteredKeys = [9, 16, 17, 18, 19, 27, 33, 34, 35, 36, 37, 38, 39, 40]; // Tab, Shift, Ctrl, Alt, Pause, Esc, Page Up/Down, Home, End, Left/Up/Right/Down arrows

        // Show a loader inside the table
\t\tvar showTableLoader = function(oElem)
\t\t{
\t\t\toElem.children('tbody').html('<tr><td class=\"datatables_overlay\" colspan=\"100\">' + \$('#page_overlay').html() + '</td></tr>');
\t\t};
\t\t// Columns definition for the table from the oLevelsProperties
\t\tvar getColumnsDefinition = function()
\t\t{
\t\t\tvar aColumnsDefinition = [];

            for (sKey in oLevelsProperties)
\t\t\t{
\t\t\t\t// Level main column
\t\t\t\taColumnsDefinition.push({
\t\t\t\t\t\"width\": \"auto\",
\t\t\t\t\t\"searchable\": true,
\t\t\t\t\t\"sortable\": true,
\t\t\t\t\t\"title\": oLevelsProperties[sKey].title,
\t\t\t\t\t\"defaultContent\": \"\",
\t\t\t\t\t\"type\": \"html\",
\t\t\t\t\t\"data\": oLevelsProperties[sKey].alias,
\t\t\t\t\t\"render\":
\t\t\t\t\t\t{_: function(data, type, row){
\t\t\t\t\t\t\tvar cellElem;
\t\t\t\t\t\t\tvar levelAltId = data.level_alias+'_'+data.id;
\t\t\t\t\t\t\tvar levelActions;
\t\t\t\t\t\t\tvar levelActionsKeys;
\t\t\t\t\t\t\tvar drilldownActionIndex;
\t\t\t\t\t\t\tvar levelPrimaryAction;
\t\t\t\t\t\t\tvar url = '';

\t\t\t\t\t\t\t// Preparing actions on the cell
\t\t\t\t\t\t\tlevelActions = oLevelsProperties[data.level_alias].actions;
\t\t\t\t\t\t\t// - Removing explicit (not default) drilldown action as it has no prupose on that browse mode
\t\t\t\t\t\t\tdelete levelActions['";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_DRILLDOWN"), "html", null, true);
        yield "'];
\t\t\t\t\t\t\t// - Removing implciit (default) drilldown action
\t\t\t\t\t\t\tif( (levelActions['default'] !== undefined) && (levelActions['default'].type === '";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_DRILLDOWN"), "html", null, true);
        yield "') )
\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\tdelete levelActions['default'];
\t\t\t\t\t\t\t}
\t\t\t\t\t\t\tlevelActionsKeys = Object.keys(levelActions);

\t\t\t\t\t\t\t// Preparing the cell data
\t\t\t\t\t\t\tcellElem = (levelActionsKeys.length > 0) ? \$('<a></a>') : \$('<span></span>');
\t\t\t\t\t\t\tcellElem.attr('data-item-id', data.id).attr('data-level-alias', data.level_alias);

\t\t\t\t\t\t\t// Building metadata
\t\t\t\t\t\t\tfor(var sPropName in data.metadata)
\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\tvar propValue = data.metadata[sPropName];
\t\t\t\t\t\t\t\tcellElem.attr('data-'+sPropName.replace('_', '-'), propValue);
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// Building tooltip for the node
\t\t\t\t\t\t\t// We have to concatenate the HTML as we return the raw HTML of the cell. If we did a jQuery.insertAfter, the tooltip would not be returned.
\t\t\t\t\t\t\t// For the same reason, tooltip widget is created in \"drawCallback\" instead of here.
                            // N°4662 - Surround tooltip with div to ensure text retrival
\t\t\t\t\t\t\tif( (data.tooltip !== undefined) && (\$('<div>'+data.tooltip+'</div>').text() !== ''))
\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\tcellElem.html( \$('<span></span>').attr('data-tooltip-content', data.tooltip).attr('data-tooltip-html-enabled', true).html(data.name).prop('outerHTML') );
\t\t\t\t\t\t\t}
\t\t\t\t\t\t\telse
\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\tcellElem.html(data.name);
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// Building actions
\t\t\t\t\t\t\tif(levelActionsKeys.length > 0)
\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t// - Primary action (click on item)
\t\t\t\t\t\t\t\tlevelPrimaryAction = levelActions[levelActionsKeys[0]];
\t\t\t\t\t\t\t\tswitch(levelPrimaryAction.type)
\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\tcase '";
        // line 97
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_VIEW"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\turl = '";
        // line 98
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 98), "generate", ["p_object_view", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 98);
        yield "'.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t                                    break;
\t\t\t\t\t\t\t\t\tcase '";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_EDIT"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\turl = '";
        // line 101
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 101), "generate", ["p_object_edit", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 101);
        yield "'.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\tcase '";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_CREATE_FROM_THIS"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\turl = levelPrimaryAction.url.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t\t\t\t\t\t\t\t\t\turl = CombodoGlobalToolbox.AddParameterToUrl(url, 'ar_token', data.action_rules_token[levelPrimaryAction.type]);
\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\tdefault:
\t\t\t\t\t\t\t\t\t    url = '#';
\t\t\t\t\t\t\t\t\t\t//console.log('Action \"'+levelPrimaryAction.type+'\" not implemented');
\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t}
\t                            SetActionUrl(cellElem, url);
\t                            SetActionOpeningTarget(cellElem, levelPrimaryAction.opening_target);

\t\t\t\t\t\t\t\t// - Secondary actions
\t\t\t\t\t\t\t\tif(levelActionsKeys.length > 1)
\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t// Retrieving secondary action (Now we also display primary action)
\t\t\t\t\t\t\t\t\tvar actionsButtons = {};
\t\t\t\t\t\t\t\t\tfor(j = 0; j < levelActionsKeys.length; j++)
\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\tactionsButtons[levelActionsKeys[j]] = levelActions[levelActionsKeys[j]];
\t\t\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t\t\t// Preparing secondary actions container
\t\t\t\t\t\t\t\t\tvar actionsElem = \$('<div></div>').addClass('pull-right group-actions');
\t\t\t\t\t\t\t\t\tcellElem.append(actionsElem);
\t\t\t\t\t\t\t\t\t// Preparing secondary actions
\t\t\t\t\t\t\t\t\tvar actionsSSTogglerElem = \$('<a class=\"glyphicon glyphicon-menu-hamburger\" data-toggle=\"collapse\" data-target=\"#item-actions-menu-'+levelAltId+'\"></a>');
\t\t\t\t\t\t\t\t\tvar actionsSSMenuElem = \$('<div id=\"item-actions-menu-'+levelAltId+'\" class=\"item-action-wrapper panel panel-default\"></div>');
\t\t\t\t\t\t\t\t\tvar actionsSSMenuContainerElem = \$('<div class=\"panel-body\"></div>');
\t\t\t\t\t\t\t\t\tactionsSSMenuElem.append(actionsSSMenuContainerElem);
\t\t\t\t\t\t\t\t\tactionsElem.append(actionsSSTogglerElem);
\t\t\t\t\t\t\t\t\tactionsElem.append(actionsSSMenuElem);

\t\t\t\t\t\t\t\t\t// Adding secondary actions
\t\t\t\t\t\t\t\t\tfor(j in actionsButtons)
\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\tvar action = actionsButtons[j];
\t\t\t\t\t\t\t\t\t\tvar actionElem = \$('<a></a>');
\t\t\t\t\t\t\t\t\t\tvar actionIconElem = \$('<span></span>').appendTo(actionElem);

\t\t\t\t\t\t\t\t\t\tswitch(action.type)
\t\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\t\tcase '";
        // line 145
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_VIEW"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\t\t\turl = '";
        // line 146
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 146), "generate", ["p_object_view", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 146);
        yield "'.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\t\tcase '";
        // line 148
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_EDIT"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\t\t\turl = '";
        // line 149
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 149), "generate", ["p_object_edit", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 149);
        yield "'.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\t\tcase '";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_CREATE_FROM_THIS"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\t\t\t\t\turl = action.url.replace(/-objectClass-/, data.class).replace(/-objectId-/, data.id);
\t\t\t\t\t\t\t\t\t\t\t\turl = CombodoGlobalToolbox.AddParameterToUrl(url, 'ar_token', data.action_rules_token[action.type]);
\t\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\t\tdefault:
\t\t\t\t\t\t\t\t\t\t\t    url = '#';
\t\t\t\t\t\t\t\t\t\t\t\t//console.log('Action \"'+action.type+'\" not implemented for secondary action');
\t\t\t\t\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\t\t\t\t}
\t                                    SetActionUrl(actionElem, url);
\t                                    SetActionOpeningTarget(actionElem, action.opening_target);

\t\t\t\t\t\t\t\t\t\t// Adding title if present
\t\t\t\t\t\t\t\t\t\tif(action.title !== undefined)
\t\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\t\tactionElem.attr('title', action.title);
\t\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\t\t// Adding icon class if present
\t\t\t\t\t\t\t\t\t\tif(action.icon_class !== undefined)
\t\t\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t\t\tactionIconElem.addClass(action.icon_class);
\t\t\t\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t\t\t\tactionElem.append(action.title);
\t\t\t\t\t\t\t\t\t\tactionsSSMenuContainerElem.append( \$('<p></p>').append(actionElem) );
\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\treturn cellElem.prop('outerHTML');
\t\t\t\t\t\t},
\t\t\t\t\t\tfilter:function (data, type, row) {
                        \treturn \$.text(\$.parseHTML(data.name));
\t\t\t\t\t\t},
\t\t\t\t\t\tsort:function (data, type, row) {
\t\t\t\t\t\t\treturn \$.text(\$.parseHTML(data.name));
\t\t\t\t\t\t},
\t\t\t\t\t},
\t\t\t\t});

                // Level's fields columns
\t\t\t\tif(oLevelsProperties[sKey].fields !== undefined)
\t\t\t\t{
\t\t\t\t\tfor(var i in oLevelsProperties[sKey].fields)
\t\t\t\t\t{
\t\t\t\t\t\taColumnsDefinition.push({
\t\t\t\t\t\t\t\"width\": \"auto\",
\t\t\t\t\t\t\t\"searchable\": true,
\t\t\t\t\t\t\t\"sortable\": true,
\t\t\t\t\t\t\t\"visible\": !oLevelsProperties[sKey].fields[i].hidden,
\t\t\t\t\t\t\t\"title\": oLevelsProperties[sKey].fields[i].label,
\t\t\t\t\t\t\t\"defaultContent\": \"\",
\t\t\t\t\t\t\t\"type\": \"html\",
\t\t\t\t\t\t\t\"data\": oLevelsProperties[sKey].alias+\".fields.\"+oLevelsProperties[sKey].fields[i].code,
\t\t\t\t\t\t\t\"render\":
\t\t\t\t\t\t\t\t{
\t\t\t\t\t\t\t\t\t_: function (data, type, row) {
\t\t\t\t\t\t\t\t\t\tvar cellElem = \$('<span></span>');

\t\t\t\t\t\t\t\t\t\t// Building value and metadata
\t\t\t\t\t\t\t\t\t\tfor (var sPropName in data) {
\t\t\t\t\t\t\t\t\t\t\tvar sPropValue = data[sPropName];
\t\t\t\t\t\t\t\t\t\t\tif (sPropName === 'value_html') {
\t\t\t\t\t\t\t\t\t\t\t\tcellElem.html(sPropValue);
\t\t\t\t\t\t\t\t\t\t\t} else {
\t\t\t\t\t\t\t\t\t\t\t\tcellElem.attr('data-' + sPropName.replace('_', '-'), sPropValue);
\t\t\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\t\treturn cellElem.prop('outerHTML');
\t\t\t\t\t\t\t\t\t},
\t\t\t\t\t\t\t\t\tsort: function (data, type, row) {
\t\t\t\t\t\t\t\t\t\treturn \$.text(\$.parseHTML(data['value_html']));
\t\t\t\t\t\t\t\t\t},
\t\t\t\t\t\t\t\t\tfilter: function (data, type, row) {
                        \t\t\t\treturn \$.text(\$.parseHTML(data['value_html']));
\t\t\t\t\t\t\t\t\t},
\t\t\t\t\t\t\t\t},
\t\t\t\t\t\t});
\t\t\t\t\t}
\t\t\t\t}
\t\t\t}

            return aColumnsDefinition;
\t\t};

        \$(document).ready(function ()
\t\t{
\t\t\tshowTableLoader(\$('#brick-content-table'));

            // Note : Those options should be externalized in an library so we can use them on any DataTables for the portal.
\t\t\t// We would just have to override / complete the necessary elements
\t\t\toTable = \$('#brick-content-table').DataTable({
\t\t\t\t\"language\": {
\t\t\t\t\t\"processing\":\t  \"";
        // line 244
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Processing"), "html", null, true);
        yield "\",
\t\t\t\t\t\"search\":\t\t  \"";
        // line 245
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Search"), "html", null, true);
        yield "\",
\t\t\t\t\t\"lengthMenu\":\t  \"";
        // line 246
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:LengthMenu"), "html", null, true);
        yield "\",
\t\t\t\t\t\"zeroRecords\":\t \"";
        // line 247
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:ZeroRecords"), "html", null, true);
        yield "\",
\t\t\t\t\t\"info\":\t\t\t\"";
        // line 248
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Info"), "html", null, true);
        yield "\",
\t\t\t\t\t\"infoEmpty\":\t   \"";
        // line 249
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:InfoEmpty"), "html", null, true);
        yield "\",
\t\t\t\t\t\"infoFiltered\":\t\"(";
        // line 250
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:InfoFiltered"), "html", null, true);
        yield ")\",
\t\t\t\t\t\"emptyTable\":\t  \"";
        // line 251
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:EmptyTable"), "html", null, true);
        yield "\",
\t\t\t\t\t\"paginate\": {
\t\t\t\t\t\t\"first\":\t  \"";
        // line 253
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:First"), "html", null, true);
        yield "\",
\t\t\t\t\t\t\"previous\":   \"";
        // line 254
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Previous"), "html", null, true);
        yield "\",
\t\t\t\t\t\t\"next\":\t   \"";
        // line 255
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Next"), "html", null, true);
        yield "\",
\t\t\t\t\t\t\"last\":\t   \"";
        // line 256
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Paginate:Last"), "html", null, true);
        yield "\"
\t\t\t\t\t},
\t\t\t\t\t\"aria\": {
\t\t\t\t\t\t\"sortAscending\":  \": ";
        // line 259
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Sort:Ascending"), "html", null, true);
        yield "\",
\t\t\t\t\t\t\"sortDescending\": \": ";
        // line 260
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Sort:Descending"), "html", null, true);
        yield "\"
\t\t\t\t\t}
\t\t\t\t},
\t\t\t\t\"lengthMenu\": [[10, 20, 50, -1], [10, 20, 50, \"";
        // line 263
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:DisplayLength:All"), "html", null, true);
        yield "\"]],
\t\t\t\t\"displayLength\": ";
        // line 264
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["iDefaultLengthList"] ?? null), "html", null, true);
        yield ",
\t\t\t\t\"dom\": '<\"row\"<\"col-sm-6\"l><\"col-sm-6\"<f><\"visible-xs\"p>>>t<\"row\"<\"col-sm-6\"i><\"col-sm-6\"p>>',
\t\t\t\t\"columns\": getColumnsDefinition(),
\t\t\t\t\"order\": [],
\t\t\t\t\"drawCallback\": function(settings){
                   // Hiding pagination if only one page
\t\t\t\t\tif(\$(this).closest('.dataTables_wrapper').find('.dataTables_paginate:last .paginate_button:not(.previous):not(.next)').length < 2)
\t\t\t\t\t{
\t\t\t\t\t\t\$(this).closest('.dataTables_wrapper').find('.dataTables_paginate, .dataTables_info').hide();
\t\t\t\t\t}
\t\t\t\t\telse
\t\t\t\t\t{
\t\t\t\t\t\t\$(this).closest('.dataTables_wrapper').find('.dataTables_paginate, .dataTables_info').show();
\t\t\t\t\t}
\t\t\t\t},
\t\t\t\t";
        // line 279
        if ((($context["sDataLoading"] ?? null) == Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL"))) {
            // line 280
            yield "\t\t\t\t\"data\": oRawDatas,
\t\t\t\t";
        } else {
            // line 282
            yield "\t\t\t\t\"processing\": true,
\t\t\t\t\"serverSide\": true,
\t\t\t\t\"ajax\": {
\t\t\t\t\t\"url\": \"";
            // line 285
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 285), "generate", ["p_browse_brick_mode", ["sBrickId" => ($context["sBrickId"] ?? null), "sBrowseMode" => Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_BROWSE_MODE_LIST")]], "method", false, false, false, 285);
            yield "\",
\t\t\t\t\t\"data\": function (d) {
\t\t\t\t\t\td.iPageNumber = Math.floor(d.start / d.length)+1;
\t\t\t\t\t\td.iListLength = d.length;
\t\t\t\t\t\td.sDataLoading = \"";
            // line 289
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_LAZY"), "html", null, true);
            yield "\";

\t\t\t\t\t\t// Prepare sort params (formatting them for direct use by DBObjectSet)
\t\t\t\t\t\td.aSortParams = {};
\t\t\t\t\t\tfor (var iSortIdx in d.order) {
\t\t\t\t\t\t\t/* oSortedColumnData {column: index, dir: 'asc'|'desc'} */
\t\t\t\t\t\t\tvar oSortedColumnData = d.order[iSortIdx];
\t\t\t\t\t\t\t/* sSortedColumnId (eg. 'L-1-1' for level's main column, or 'L-1-1.fields.ATTCODE' for other columns) */
\t\t\t\t\t\t\tvar sSortedColumnId = d.columns[oSortedColumnData.column].data;

\t\t\t\t\t\t\t// Make proper attribute alias for OQL from column ID
\t\t\t\t\t\t\t// - Main level column (we have to retrieve the attcode from the level properties)
\t\t\t\t\t\t\tif (sSortedColumnId.indexOf('.fields') < 0) {
\t\t\t\t\t\t\t\tvar sSortedAttributeAlias = sSortedColumnId+'.'+oLevelsProperties[sSortedColumnId].name_att;
\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t// - Optional fields (attcode is already in the column ID, we just have to clean it)
\t\t\t\t\t\t\telse {
\t\t\t\t\t\t\t\tvar sSortedAttributeAlias = sSortedColumnId.replace('.fields', '');
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\td.aSortParams[sSortedAttributeAlias] = (oSortedColumnData.dir === 'asc');
\t\t\t\t\t\t}


\t\t\t\t\t\tif (d.search.value)
\t\t\t\t\t\t{
\t\t\t\t\t\t\td.sSearchValue = d.search.value;
\t\t\t\t\t\t}
\t\t\t\t\t}
\t\t\t\t},
\t\t\t\t";
        }
        // line 320
        yield "\t\t\t\t\"search\": {
\t\t\t\t\t\"caseInsensitive\": true,
\t\t\t\t\t";
        // line 322
        if ( !(null === ($context["sSearchValue"] ?? null))) {
            // line 323
            yield "\t\t\t\t\t\"search\": \"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sSearchValue"] ?? null), "js"), "html", null, true);
            yield "\",
\t\t\t\t\t";
        }
        // line 325
        yield "\t\t\t\t},
\t\t\t});
\t\t\t// Overrides filter input to apply throttle. Otherwise, an ajax request is send each time a key is pressed
\t\t\t// Also removes accents from search string
\t\t\t// Note : The '.off()' call is to unbind event from DataTables that where triggered before we could intercept anything
\t\t\t\$('#brick-content-table_filter input').off().on('keyup', function(event){
\t\t\t\tvar me = this;

                // We trigger the search only if those keys where not pressed
\t\t\t\tif(aKeyTimeoutFilteredKeys.indexOf(event.which) < 0)
\t\t\t\t{
\t\t\t\t\tclearTimeout(oKeyTimeout);
\t\t\t\t\toKeyTimeout = setTimeout(function() {
\t\t\t\t\t\toTable.search(me.value.latinise()).draw();
\t\t\t\t\t}, iSearchThrottle);
\t\t\t\t}
\t\t\t});
\t\t\t// Shows a loader in the table when processing
\t\t\t\$('#brick-content-table').on('processing.dt', function(event, settings, processing){
\t\t\t\tif(processing === true)
\t\t\t\t{
\t\t\t\t\tshowTableLoader(\$(this));
\t\t\t\t}
\t\t\t});

            // Auto collapse item actions popup
\t\t\t\$('body').on('click', function(){
\t\t\t\t\$('table .item-action-wrapper.collapse.in').collapse('hide');
\t\t\t});
\t\t});
\t</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/browse/mode_list.html.twig";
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
        return array (  506 => 325,  500 => 323,  498 => 322,  494 => 320,  460 => 289,  453 => 285,  448 => 282,  444 => 280,  442 => 279,  424 => 264,  420 => 263,  414 => 260,  410 => 259,  404 => 256,  400 => 255,  396 => 254,  392 => 253,  387 => 251,  383 => 250,  379 => 249,  375 => 248,  371 => 247,  367 => 246,  363 => 245,  359 => 244,  263 => 151,  258 => 149,  254 => 148,  249 => 146,  245 => 145,  200 => 103,  195 => 101,  191 => 100,  186 => 98,  182 => 97,  142 => 60,  137 => 58,  93 => 17,  89 => 16,  85 => 15,  81 => 14,  74 => 11,  67 => 10,  58 => 4,  51 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/browse/mode_list.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/browse/mode_list.html.twig");
    }
}
