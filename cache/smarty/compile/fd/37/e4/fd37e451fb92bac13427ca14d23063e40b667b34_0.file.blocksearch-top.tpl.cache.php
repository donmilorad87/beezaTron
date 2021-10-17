<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:36
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\blocksearch\blocksearch-top.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c9458771a85_09164926',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fd37e451fb92bac13427ca14d23063e40b667b34' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\blocksearch\\blocksearch-top.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c9458771a85_09164926 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->compiled->nocache_hash = '1180014978616c94587520f1_65248212';
?>
<div id="search_block_top" class="col-sm-4 col-md-5" role="search">
  <form id="searchbox" method="get" action="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['link']->value->getPageLink('search',null,null,null,false,null,true), ENT_QUOTES, 'UTF-8', true);?>
" >
    <input type="hidden" name="controller" value="search">
    <input type="hidden" name="orderby" value="position">
    <input type="hidden" name="orderway" value="desc">
    <div class="input-group input-group-lg">
      <input class="form-control" type="search" id="search_query_top" name="search_query" placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Search','mod'=>'blocksearch'),$_smarty_tpl ) );?>
" value="<?php echo stripslashes(mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['search_query']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8'));?>
" required aria-label="Search our site">
      <span class="input-group-btn">
        <button class="btn btn-primary" type="submit" name="submit_search" title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Search','mod'=>'blocksearch'),$_smarty_tpl ) );?>
"><i class="icon icon-search"></i></button>
      </span>
    </div>
  </form>
</div>
<?php }
}
