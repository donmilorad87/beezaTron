<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:24:39
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\blocksearch\blocksearch-top.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c9497339909_49070602',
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
  'cache_lifetime' => 31536000,
),true)) {
function content_616c9497339909_49070602 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="search_block_top" class="col-sm-4 col-md-5" role="search">
  <form id="searchbox" method="get" action="//local.beezatron.com/search" >
    <input type="hidden" name="controller" value="search">
    <input type="hidden" name="orderby" value="position">
    <input type="hidden" name="orderway" value="desc">
    <div class="input-group input-group-lg">
      <input class="form-control" type="search" id="search_query_top" name="search_query" placeholder="Pronađi" value="" required aria-label="Search our site">
      <span class="input-group-btn">
        <button class="btn btn-primary" type="submit" name="submit_search" title="Pronađi"><i class="icon icon-search"></i></button>
      </span>
    </div>
  </form>
</div>
<?php }
}
