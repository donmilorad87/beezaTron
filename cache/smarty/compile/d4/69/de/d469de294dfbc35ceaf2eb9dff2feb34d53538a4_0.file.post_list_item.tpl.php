<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:24:55
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\beesblog\views\templates\front\post_list_item.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c94a7974a83_38360791',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd469de294dfbc35ceaf2eb9dff2feb34d53538a4' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\beesblog\\views\\templates\\front\\post_list_item.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./post_info.tpl' => 1,
  ),
),false)) {
function content_616c94a7974a83_38360791 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_assignInScope('imagePath', Media::getMediaPath(BeesBlog::getPostImagePath($_smarty_tpl->tpl_vars['post']->value->id)));
$_smarty_tpl->_assignInScope('postPath', BeesBlog::GetBeesBlogLink('beesblog_post',array('blog_rewrite'=>$_smarty_tpl->tpl_vars['post']->value->link_rewrite)));?>
<div class="clearfix beesblog-post-list-item">
    <div id="beesblog-post-<?php echo intval($_smarty_tpl->tpl_vars['post']->value->id);?>
">
       <?php if (($_smarty_tpl->tpl_vars['imagePath']->value)) {?>
                <a title="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" href="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['postPath']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
                    <img class="img-responsive" alt="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" src="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['imagePath']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
                </a>
            <?php }?>
        <h4 class="title_block">
            <a title="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" href="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['postPath']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
"><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</a>
        </h4>
        <?php $_smarty_tpl->_subTemplateRender("file:./post_info.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
        <div class="beesblog-post-list-summary">
            <span class="clearfix">
                <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->getSummary(), ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
&nbsp;
              </span>
            <a title="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" href="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['postPath']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" class="beesblog-read-more-link">
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Read more','mod'=>'beesblog'),$_smarty_tpl ) );?>

            </a>
        </div>
    </div>
</div>
<?php }
}
