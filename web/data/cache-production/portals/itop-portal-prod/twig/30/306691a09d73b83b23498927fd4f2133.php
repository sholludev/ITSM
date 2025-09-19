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

/* itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig */
class __TwigTemplate_3e61fe67133b65ce0d83c2f0ea0cd3ac extends Template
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
            'pPageScripts' => [$this, 'block_pPageScripts'],
            'bBrowseMainContent' => [$this, 'block_bBrowseMainContent'],
            'pPageLiveScripts' => [$this, 'block_pPageLiveScripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("page", "Combodo\\iTop\\Portal\\Brick\\BrowseBrick", ($context["oBrick"] ?? null)), "itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 12
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 13
        yield "\t";
        yield from $this->yieldParentBlock("pPageScripts", $context, $blocks);
        yield "
\t<script type=\"text/javascript\" src=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($_v0 = ($context["app"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["combodo.portal.base.absolute_url"] ?? null) : null), "html", null, true);
        yield "lib/jquery-treelistfilter/js/TreeListFilter.js\"></script>
";
        yield from [];
    }

    // line 17
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_bBrowseMainContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 18
        yield "\t<div class=\"row\" id=\"brick_content_toolbar\">
\t\t<div class=\"col-xs-4 col-sm-2 col-lg-1\">
\t\t\t<div class=\"btn-group btn-group-justified btn-group-sm\">
\t\t\t\t<a href=\"#\" class=\"btn btn-default\" id=\"btn-collapse-all\" title=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Browse:Tree:CollapseAll"), "html", null, true);
        yield "\">-</a>
\t\t\t\t<a href=\"#\" class=\"btn btn-default\" id=\"btn-expand-all\" title=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Browse:Tree:ExpandAll"), "html", null, true);
        yield "\">+</a>
\t\t\t</div>
\t\t</div>
\t\t<div class=\"col-xs-8 col-sm-10 col-lg-11 text-right\">
\t\t\t<label>";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Portal:Datatables:Language:Search"), "html", null, true);
        yield "<input type=\"search\" class=\"form-control input-sm\" id=\"brick_search_field\" placeholder=\"\" aria-controls=\"brick_main_table\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sSearchValue"] ?? null), "html", null, true);
        yield "\"></label>
\t\t</div>
\t</div>
\t<ul class=\"list-group tree\" id=\"brick_content_tree\" data-level-id=\"L\">
\t</ul>

\t<div id=\"brick_content_empty\" class=\"text-center\">
\t\t";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_s')->getCallable()("Brick:Portal:Browse:Filter:NoData"), "html", null, true);
        yield "
\t</div>
\t<div id=\"brick_tree_overlay\">
\t\t<div class=\"overlay_content\">
            ";
        // line 37
        yield from $this->loadTemplate($this->extensions['Combodo\iTop\Portal\Twig\TemplatesTwigExtension']->GetTemplate("loader"), "itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig", 37)->unwrap()->yield($context);
        // line 38
        yield "\t\t</div>
\t</div>
";
        yield from [];
    }

    // line 42
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_pPageLiveScripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 43
        yield "\t";
        yield from $this->yieldParentBlock("pPageLiveScripts", $context, $blocks);
        yield "

\t<script type=\"text/javascript\">
\t\tvar sNodeCollapsedClass = 'glyphicon-menu-right';
\t\tvar sNodeExpandedClass = 'glyphicon-menu-down';
\t\tvar sNodeLoadingClass = 'glyphicon-refresh keep-spinning';
\t\tvar iSearchDelay = 500;
\t\tvar sBrowseMode = '";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sBrowseMode"] ?? null), "html", null, true);
        yield "';
\t\tvar oLevelsProperties = ";
        // line 51
        yield ($context["aLevelsProperties"] ?? null);
        yield ";
\t\tvar oRawDatas = ";
        // line 52
        yield ($context["aItems"] ?? null);
        yield ";
\t\tvar bIsFullyLoaded = ('";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sDataLoading"] ?? null), "html", null, true);
        yield "' === '";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL"), "html", null, true);
        yield "') ? true : false;

\t\t// Collapses / Expands all the tree nodes
\t\tvar collapseAll = function()
\t\t{
\t\t\t\$('#brick_content_tree .tree').toggle(false);
\t\t\t\$('#brick_content_tree .tree-toggle .glyphicon').removeClass(sNodeExpandedClass+' '+sNodeLoadingClass).addClass(sNodeCollapsedClass);
\t\t};
\t\tvar expandAll = function()
\t\t{
\t\t\t\$('#brick_content_tree .tree').toggle(true);
\t\t\t\$('#brick_content_tree .tree-toggle .glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeLoadingClass).addClass(sNodeExpandedClass);
\t\t};
\t\t// Show a loader over the tree
\t\tvar showTreeLoader = function()
\t\t{
\t\t\t\$(\"#brick_content_tree\").hide();
\t\t\t\$('#brick_tree_overlay').show();
\t\t};
\t\t// Hide the loader over the tree
\t\tvar hideTreeLoader = function()
\t\t{
\t\t\t\$('#brick_tree_overlay').hide();
\t\t\t\$(\"#brick_content_tree\").show();
\t\t};
\t\t// Registers the toggle listeners on the tree nodes. Used after every AJAX calls.
\t\tvar registerToggleListeners = function()
\t\t{
\t\t\t\$('#brick_content_tree .tree-toggle').off('click').on('click', function (oEvent) {
\t\t\t\toEvent.preventDefault();

\t\t\t\t// Forcing subitems to expand after a filter, so we can browse subitems of a filtered item. Else is the regular toggle
\t\t\t\tif(\$(this).parent().children('ul.tree:visible').length > 0 && \$(this).parent().children('ul.tree:visible').children('li:visible').length === 0)
\t\t\t\t{
\t\t\t\t\t\$(this).parent().children('ul.tree').children('li').toggle(true);
\t\t\t\t}else{
\t\t\t\t\t\$(this).parent().children('ul.tree').toggle(200);
\t\t\t\t}

\t\t\t\t// Toggling glyphicon class
\t\t\t\tif(\$(this).find('.glyphicon').hasClass(sNodeCollapsedClass))
\t\t\t\t{
\t\t\t\t\t\$(this).find('.glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeLoadingClass).addClass(sNodeExpandedClass);
\t\t\t\t}
\t\t\t\telse
\t\t\t\t{
\t\t\t\t\t\$(this).find('.glyphicon').removeClass(sNodeExpandedClass+' '+sNodeLoadingClass).addClass(sNodeCollapsedClass);
\t\t\t\t}

\t\t\t\t// Check if the node has no children, if so we try to load them through AJAX (Only for the current item)
\t\t\t\tif(\$(this).parent().children('ul.tree').children('li').length === 0)
\t\t\t\t{
\t\t\t\t\t\$(this).find('.glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeExpandedClass).addClass(sNodeLoadingClass);
\t\t\t\t\tloadChildNodes(\$(this).attr('data-level-alias'), \$(this).attr('data-item-id'));
\t\t\t\t}
\t\t\t});

            // Allows link in item's description to work. Otherwise, the predentDefault of the item takes over.
            \$('#brick_content_tree .list-group-item-description a').off('click').on('click', function(oEvent){
                oEvent.stopPropagation();
            });
\t\t};
\t\t// Registers the filter listeners on the tree.
\t\tvar registerFilterListeners = function()
\t\t{
\t\t\t\$('#brick_search_field').treeListFilter('#brick_content_tree', iSearchDelay, filterResultsHandler);
\t\t};
\t\tvar filterResultsHandler = function()
\t\t{
\t\t\t// If results shows intermediate levels without any leaves under, we show all its children.
\t\t\t\$('#brick_content_tree .list-group-item:visible').each(function(iIndex, oElement){
\t\t\t\tif(\$(oElement).find('.list-group.tree:visible').length === 0)
\t\t\t\t{
\t\t\t\t\t\$(oElement).find('.list-group.tree:not(:visible)').show();
\t\t\t\t\t\$(oElement).find('.list-group.tree:not(:visible) .list-group-item').show();
\t\t\t\t}
\t\t\t\telse if(\$(oElement).find('.list-group.tree:visible .list-group-item:visible').length === 0)
\t\t\t\t{
\t\t\t\t\t\$(oElement).find('.list-group.tree:visible .list-group-item:not(:visible)').show();
\t\t\t\t}
\t\t\t});

\t\t\t// Show / hide empty data message
\t\t\tif(bIsFullyLoaded)
\t\t\t{
\t\t\t\thideTreeLoader();

\t\t\t\tif(\$('#brick_content_tree > .list-group-item:visible').length > 0)
\t\t\t\t{
\t\t\t\t\t\$('#brick_content_empty').hide();
\t\t\t\t}
\t\t\t\telse
\t\t\t\t{
\t\t\t\t\t\$('#brick_content_empty').show();
\t\t\t\t}
\t\t\t}

            // hide/show tree items filter data when search input is empty/notEmpty
            \$('.tree-item-filter-data').toggle(\$('#brick_search_field').val() !== '');

\t\t\texpandAll();
\t\t};
\t\t// Load current node childnodes throught AJAX
\t\tvar loadChildNodes = function(sLevelAlias, sNodeId)
\t\t{
\t\t\tvar sUrl = '";
        // line 158
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 158), "generate", ["p_browse_brick_mode_tree", ["sBrickId" => ($context["sBrickId"] ?? null), "sBrowseMode" => ($context["sBrowseMode"] ?? null), "sLevelAlias" => "-sLevelAlias-", "sNodeId" => "-sNodeId-"]], "method", false, false, false, 158);
        yield "';
\t\t\tsUrl = sUrl.replace(/-sLevelAlias-/, sLevelAlias).replace(/-sNodeId-/, sNodeId);

\t\t\t\$.ajax(sUrl)
\t\t\t.done(function(data) {
\t\t\t\t\$('#brick_content_tree .tree-toggle[data-level-alias=\"'+sLevelAlias+'\"][data-item-id=\"'+sNodeId+'\"] .glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeLoadingClass).addClass(sNodeExpandedClass);
\t\t\t\tfor(index in data.data)
\t\t\t\t{
\t\t\t\t\tvar sublevel = data.data[index];
\t\t\t\t\tvar sublevelData = {};
\t\t\t\t\tsublevelData[sublevel.level_alias+\"::\"+sublevel.id] = sublevel;
\t\t\t\t\tbuildTree(sublevelData, sLevelAlias+\"::\"+sNodeId, false);
\t\t\t\t}
\t\t\t\tregisterToggleListeners();
\t\t\t})
\t\t\t.fail(function() {
\t\t\t\talert('";
        // line 174
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('dict_format')->getCallable()("Error:XHR:Fail", Twig\Extension\CoreExtension::constant("ITOP_APPLICATION_SHORT")), "html", null, true);
        yield "');
\t\t\t});
\t\t};
\t\t// Build tree nodes from data under the nodeId
\t\tvar buildTree = function(data, nodeId, isRootLevel)
\t\t{
\t\t\tif(nodeId === undefined)
\t\t\t{
\t\t\t\t// We are on the root node
\t\t\t\tnodeId = 'L';
\t\t\t\t\$('ul[data-level-id=\"'+nodeId+'\"]').html('');
\t\t\t}
\t\t\tif(isRootLevel === undefined)
\t\t\t{
\t\t\t\tisRootLevel = true;
\t\t\t}

\t\t\t\$.each(data, function(i, item){
\t\t\t\tvar levelId = item.level_alias+'::'+item.id;
\t\t\t\tvar levelAltId = item.level_alias+'_'+item.id;
\t\t\t\tvar levelActions = oLevelsProperties[item.level_alias].actions;
\t\t\t\tvar levelActionsKeys = Object.keys(levelActions);
\t\t\t\tvar levelPrimaryAction = levelActions[levelActionsKeys[0]];
\t\t\t\tvar url = '';

                var liElem = \$('<li></li>').addClass('list-group-item');
                var spanElem = \$('<span></span>').addClass('tree-item-wrapper').attr('data-item-id', item.id).attr('data-level-alias', item.level_alias);
                spanElem.attr('data-tree-additional-search', item['filter_data']['values']);
                var nameElem = \$('<a></a>').addClass('tree-item').text(item.name);
                // Building node
                \$('ul[data-level-id=\"'+nodeId+'\"]').append(liElem);
                spanElem.append(nameElem);
                spanElem.append('<div class=\"tree-item-filter-data\">' + item['filter_data']['values_and_codes'] + '</div>');
                liElem.append(spanElem);

                // Delegating a click on <span> to its child <a> element
                // N°5396 - Fix BrowseBrick tree \"opening_target\" mode for \"self\" and \"new\" values
                spanElem.on('click', function (event) {
                    var aElem = \$(this).children('a.tree-item')[0];
                    if (aElem !== event.target) {
                        aElem.trigger('click');
                    }
                });

                // Building tooltip for the node
                // N°4662 - Surround tooltip with div to ensure text retrival
                if ((item.tooltip !== undefined) && (\$('<div>'+item.tooltip+'</div>').text() !== ''))
                {
                    nameElem.attr('data-tooltip-content', item.tooltip).attr('data-tooltip-html-enabled', true);
                    CombodoTooltip.InitTooltipFromMarkup(nameElem);
                }
                // Building description for the node
                if ((item.description !== undefined) && (item.description !== ''))
                {
                    spanElem.append(\$('<span class=\"list-group-item-description\">'+item.description+'</span>'));
                }

\t\t\t\t// Building actions for that node
\t\t\t\tswitch(levelPrimaryAction.type)
\t\t\t\t{
\t\t\t\t\tcase '";
        // line 234
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_DRILLDOWN"), "html", null, true);
        yield "':
                        spanElem.addClass('tree-toggle');
                        nameElem.html('<span class=\"glyphicon '+sNodeCollapsedClass+'\" aria-hidden=\"true\"></span><span class=\"list-group-item-text\">'+nameElem.text()+'</span>');
                        break;
\t\t\t\t\tcase '";
        // line 238
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_VIEW"), "html", null, true);
        yield "':
\t\t\t\t\t\turl = '";
        // line 239
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 239), "generate", ["p_object_view", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 239);
        yield "'.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\tSetActionUrl(nameElem, url);
                        SetActionOpeningTarget(nameElem, levelPrimaryAction.opening_target);
                        break;
\t\t\t\t\tcase '";
        // line 243
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_EDIT"), "html", null, true);
        yield "':
\t\t\t\t\t\turl = '";
        // line 244
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 244), "generate", ["p_object_edit", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 244);
        yield "'.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\tSetActionUrl(nameElem, url);
                        SetActionOpeningTarget(nameElem, levelPrimaryAction.opening_target);
                        break;
\t\t\t\t\tcase '";
        // line 248
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_CREATE_FROM_THIS"), "html", null, true);
        yield "':
\t\t\t\t\t\turl = levelPrimaryAction.url.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\turl = CombodoGlobalToolbox.AddParameterToUrl(url, 'ar_token', item.action_rules_token[levelPrimaryAction.type]);
\t\t\t\t\t\tSetActionUrl(nameElem, url);
                        SetActionOpeningTarget(nameElem, levelPrimaryAction.opening_target);
\t\t\t\t\t\tbreak;
\t\t\t\t\tdefault:
\t\t\t\t\t\t//console.log('Action \"'+levelPrimaryAction.type+'\" not implemented for primary action');
\t\t\t\t\t\tbreak;
\t\t\t\t}
\t\t\t\t
\t\t\t\tif(levelActionsKeys.length > 1)
\t\t\t\t{
\t\t\t\t\t// Retrieving secondary action (Now we also display primary action)
\t\t\t\t\tvar actionsButtons = {};
\t\t\t\t\tfor(j = 0; j < levelActionsKeys.length; j++)
\t\t\t\t\t{
\t\t\t\t\t\tactionsButtons[levelActionsKeys[j]] = levelActions[levelActionsKeys[j]];
\t\t\t\t\t}

\t\t\t\t\t// Preparing secondary actions container
\t\t\t\t\tvar actionsElem = \$('<div></div>').addClass('list-group-item-actions');
\t\t\t\t\tliElem.append(actionsElem);
\t\t\t\t\t// Checking if a menu is necessary
\t\t\t\t\tvar actionsSSTogglerElem = \$('<a class=\"glyphicon glyphicon-menu-hamburger\" data-toggle=\"collapse\" data-target=\"#item-actions-menu-'+levelAltId+'\"></a>');
\t\t\t\t\tvar actionsSSMenuElem = \$('<div id=\"item-actions-menu-'+levelAltId+'\" class=\"item-action-wrapper panel panel-default\"></div>');
\t\t\t\t\tvar actionsSSMenuContainerElem = \$('<div class=\"panel-body\"></div>');
\t\t\t\t\tactionsSSMenuElem.append(actionsSSMenuContainerElem);
\t\t\t\t\tactionsElem.append(actionsSSTogglerElem);
\t\t\t\t\tactionsElem.append(actionsSSMenuElem);

\t\t\t\t\t// Adding secondary actions
\t\t\t\t\tfor(j in actionsButtons)
\t\t\t\t\t{
\t\t\t\t\t\tvar action = actionsButtons[j];
\t\t\t\t\t\tvar actionElem = \$('<a></a>');
\t\t\t\t\t\tvar actionIconElem = \$('<span></span>').appendTo(actionElem);

\t\t\t\t\t\tswitch(action.type)
\t\t\t\t\t\t{
\t\t\t\t\t\t\tcase '";
        // line 288
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_VIEW"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\turl = '";
        // line 289
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 289), "generate", ["p_object_view", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 289);
        yield "'.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\tcase '";
        // line 291
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_EDIT"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\turl = '";
        // line 292
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 292), "generate", ["p_object_edit", ["sObjectClass" => "-objectClass-", "sObjectId" => "-objectId-"]], "method", false, false, false, 292);
        yield "'.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\tcase '";
        // line 294
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\BrowseBrick::ENUM_ACTION_CREATE_FROM_THIS"), "html", null, true);
        yield "':
\t\t\t\t\t\t\t\turl = action.url.replace(/-objectClass-/, item.class).replace(/-objectId-/, item.id);
\t\t\t\t\t\t\t\turl = CombodoGlobalToolbox.AddParameterToUrl(url, 'ar_token', item.action_rules_token[action.type]);
\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t\tdefault:
\t\t\t\t\t\t\t    url = '#';
\t\t\t\t\t\t\t\t//console.log('Action \"'+action.type+'\" not implemented for secondary action');
\t\t\t\t\t\t\t\tbreak;
\t\t\t\t\t\t}
                        SetActionUrl(actionElem, url);
                        SetActionOpeningTarget(actionElem, action.opening_target);

                        // Adding title if present
\t\t\t\t\t\tif(action.title !== undefined)
\t\t\t\t\t\t{
\t\t\t\t\t\t\tactionElem.attr('title', action.title);
\t\t\t\t\t\t}
\t\t\t\t\t\t// Adding icon class if present
\t\t\t\t\t\tif(action.icon_class !== undefined)
\t\t\t\t\t\t{
\t\t\t\t\t\t\tactionIconElem.addClass(action.icon_class);
\t\t\t\t\t\t}

\t\t\t\t\t\tactionElem.append(action.title);
\t\t\t\t\t\tactionsSSMenuContainerElem.append( \$('<p></p>').append(actionElem) );
\t\t\t\t\t}
\t\t\t\t}

\t\t\t\t// Building subnodes if necessary
\t\t\t\tvar ulElem  = \$('<ul></ul>').addClass('list-group').addClass('tree').attr('data-level-id', levelId);
\t\t\t\tliElem.append(ulElem);
\t\t\t\tif(item.subitems.length !== 0)
\t\t\t\t{
\t\t\t\t\tbuildTree(item.subitems, levelId, false);
\t\t\t\t}
\t\t\t});

\t\t\t// Update listeners
\t\t\tif(isRootLevel)
\t\t\t{
\t\t\t\tregisterToggleListeners();
\t\t\t}
\t\t};

\t\t// N°3995: Loader is shown immediately, otherwise when we have a huge amount of items, we can have a bottleneck on the buildTree() function, blocking the display of the loader
\t\tshowTreeLoader();
\t\t\$(document).ready(function(){
\t\t\t// Init expand/collapse all buttons
\t\t\t\$('#btn-collapse-all').on('click', function (oEvent) {
\t\t\t    oEvent.preventDefault();
\t\t\t\tcollapseAll();
\t\t\t});
\t\t\t\$('#btn-expand-all').on('click', function (oEvent) {
                oEvent.preventDefault();
                if(!bIsFullyLoaded)
\t\t\t\t{
\t\t\t\t\t// Show a loader while fetching results
\t\t\t\t\tshowTreeLoader();

\t\t\t\t\t// If we don't do that now, we have have several calls
\t\t\t\t\tbIsFullyLoaded = true;

\t\t\t\t\t// Display loader by toggling glyphicon class
\t\t\t\t\t\$('#brick_content_tree .tree-toggle .glyphicon.'+sNodeCollapsedClass).removeClass(sNodeCollapsedClass).addClass(sNodeLoadingClass);

\t\t\t\t\t// Load the whole tree
\t\t\t\t\t\$.ajax('";
        // line 360
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 360), "generate", ["p_browse_brick_mode", ["sBrickId" => ($context["sBrickId"] ?? null), "sBrowseMode" => ($context["sBrowseMode"] ?? null), "sDataLoading" => Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL")]], "method", false, false, false, 360);
        yield "')
\t\t\t\t\t.done(function(data)
\t\t\t\t\t{
\t\t\t\t\t\tbuildTree(data.data);
\t\t\t\t\t})
\t\t\t\t\t.fail(function(){
\t\t\t\t\t\tbIsFullyLoaded = false;
\t\t\t\t\t})
\t\t\t\t\t.always(function(){
\t\t\t\t\t\t\$('#brick_content_tree .tree-toggle .glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeLoadingClass).addClass(sNodeExpandedClass);
\t\t\t\t\t\t// Hide loader no matter what
\t\t\t\t\t\thideTreeLoader();
\t\t\t\t\t});
\t\t\t\t}
\t\t\t\telse
\t\t\t\t{
\t\t\t\t\t\$('#brick_content_tree .tree-toggle .glyphicon').removeClass(sNodeCollapsedClass+' '+sNodeLoadingClass).addClass(sNodeExpandedClass);
\t\t\t\t}
\t\t\t\texpandAll();
\t\t\t});

\t\t\t// Init filter field
\t\t\t// Note : If placed in the registerFilterListeners function, must be before the .treeListFilter as the off('change') will remove .treeListFilter
\t\t\t\$('#brick_search_field').on('change', function(oEvent){
\t\t\t\t// Show a loader while fetching/filtering results
\t\t\t\tshowTreeLoader();

\t\t\t\tif(!bIsFullyLoaded)
\t\t\t\t{

\t\t\t\t\t// We don't want to trigger TreeListFilter yet
\t\t\t\t\toEvent.stopPropagation();

\t\t\t\t\t// Load the whole tree
\t\t\t\t\t\$.ajax('";
        // line 394
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "url_generator", [], "any", false, false, false, 394), "generate", ["p_browse_brick_mode", ["sBrickId" => ($context["sBrickId"] ?? null), "sBrowseMode" => ($context["sBrowseMode"] ?? null), "sDataLoading" => Twig\Extension\CoreExtension::constant("Combodo\\iTop\\Portal\\Brick\\AbstractBrick::ENUM_DATA_LOADING_FULL")]], "method", false, false, false, 394);
        yield "')
\t\t\t\t\t.done(function(data)
\t\t\t\t\t{
\t\t\t\t\t\tbIsFullyLoaded = true;
\t\t\t\t\t\t// Updating tree
\t\t\t\t\t\tbuildTree(data.data);
\t\t\t\t\t\t// Trigerring filter
\t\t\t\t\t\t\$('#brick_search_field').trigger('change');
\t\t\t\t\t})
\t\t\t\t\t.fail(function(){
\t\t\t\t\t\tbIsFullyLoaded = false;
\t\t\t\t\t})
\t\t\t\t\t.always(function(){
\t\t\t\t\t\t// We don't need to call this because it will be called as a callback when \"change\" event is triggered on treeListFilter
\t\t\t\t\t\t//filterResultsHandler();
\t\t\t\t\t});
\t\t\t\t}
\t\t\t\telse
\t\t\t\t{
\t\t\t\t\t// // We don't need to call this because it will be called as a callback when \"change\" event is triggered on treeListFilter
\t\t\t\t\tfilterResultsHandler();
\t\t\t\t}
\t\t\t});

\t\t\t// Auto collapse item actions popup
\t\t\t\$('body').on('click', function(){
\t\t\t\t\$('#brick_content_tree .item-action-wrapper.collapse.in').collapse('hide');
\t\t\t});

\t\t\t// Build the tree (collapsed)
\t\t\tbuildTree(oRawDatas);
\t\t\thideTreeLoader();
\t\t\tregisterFilterListeners();
\t\t\tcollapseAll();

            // Open first level if only one item and not pre-filtering
            if( (\$('#brick_content_tree > .list-group-item').length == 1) && (\$('#brick_search_field').val() === '') )
            {
                setTimeout(function(){
                    \$('#brick_content_tree > .list-group-item > .tree-toggle').trigger('click');
                }, 300);
            }

\t\t\t";
        // line 437
        if (((!(null === ($context["sSearchValue"] ?? null))) && (($context["sSearchValue"] ?? null) != ""))) {
            // line 438
            yield "\t\t\t\t// Filters from default value
\t\t\t\t\$('#brick_search_field').trigger('change');
\t\t\t";
        }
        // line 441
        yield "\t\t});
\t</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig";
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
        return array (  593 => 441,  588 => 438,  586 => 437,  540 => 394,  503 => 360,  434 => 294,  429 => 292,  425 => 291,  420 => 289,  416 => 288,  373 => 248,  366 => 244,  362 => 243,  355 => 239,  351 => 238,  344 => 234,  281 => 174,  262 => 158,  152 => 53,  148 => 52,  144 => 51,  140 => 50,  129 => 43,  122 => 42,  115 => 38,  113 => 37,  106 => 33,  94 => 26,  87 => 22,  83 => 21,  78 => 18,  71 => 17,  64 => 14,  59 => 13,  52 => 12,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig", "/var/www/html/bmkg-itsm-3.2.2-1/web/env-production/itop-portal-base/portal/templates/bricks/browse/mode_tree.html.twig");
    }
}
