<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:37
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\blocktopmenu\blocktopmenu.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c945920eb24_92830350',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1e57b322423d865630552159a0afdde53750d42e' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\blocktopmenu\\blocktopmenu.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c945920eb24_92830350 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->compiled->nocache_hash = '258493010616c94591f3918_69822994';
if ($_smarty_tpl->tpl_vars['MENU']->value != '') {?>
    <nav>
        <div id="block_top_menu" class="sf-contener clearfix col-lg-12">
            <div class="cat-title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Menu','mod'=>'blocktopmenu'),$_smarty_tpl ) );?>
</div>
            <ul class="sf-menu clearfix menu-content">
                <?php echo $_smarty_tpl->tpl_vars['MENU']->value;?>

                <?php if ($_smarty_tpl->tpl_vars['MENU_SEARCH']->value) {?>
                    <li class="sf-search noBack" style="float:right">
                        <form id="searchbox" action="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getPageLink('search'), ENT_QUOTES, 'UTF-8', true);?>
" method="get">
                            <p>
                                <input type="hidden" name="controller" value="search">
                                <input type="hidden" value="position" name="orderby">
                                <input type="hidden" value="desc" name="orderway">
                                <input type="text" name="search_query"
                                       value="<?php if ((isset($_GET['search_query']))) {
echo htmlspecialchars($_GET['search_query'], ENT_QUOTES, 'UTF-8', true);
}?>">
                            </p>
                        </form>
                    </li>
                <?php }?>
            </ul>
        </div>
    </nav>
<?php }
}
}
