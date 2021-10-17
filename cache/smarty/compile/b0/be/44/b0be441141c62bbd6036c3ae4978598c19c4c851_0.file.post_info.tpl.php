<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:24:45
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\beesblog\views\templates\front\post_info.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c949d9e6ff0_38280521',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b0be441141c62bbd6036c3ae4978598c19c4c851' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\beesblog\\views\\templates\\front\\post_info.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c949d9e6ff0_38280521 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\beezaTron\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<div class="beesblog-post-info">
    <?php if ((isset($_smarty_tpl->tpl_vars['showAuthor']->value)) && $_smarty_tpl->tpl_vars['showAuthor']->value) {?>
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Posted by','mod'=>'beesblog'),$_smarty_tpl ) );?>

        <span>
            <?php if ($_smarty_tpl->tpl_vars['authorStyle']->value) {?>
                <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->employee->firstname, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
 <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->employee->lastname, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

            <?php } else { ?>
                 <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->employee->lastname, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
 <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->employee->firstname, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

            <?php }?>
        </span>
    <?php }?>
    <?php if ((isset($_smarty_tpl->tpl_vars['showDate']->value)) && $_smarty_tpl->tpl_vars['showDate']->value) {?>
        <i class="icon icon-time"></i>&nbsp;
        <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value->published);?>

    <?php }?>

    <i class="icon icon-sitemap"></i>&nbsp;
    <span>
        <a href="<?php echo BeesBlog::GetBeesBlogLink('beesblog_category',array('cat_rewrite'=>$_smarty_tpl->tpl_vars['post']->value->category->link_rewrite));?>
">
            <?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->category->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

        </a>
    </span>
    <?php if ((isset($_smarty_tpl->tpl_vars['showComments']->value)) && $_smarty_tpl->tpl_vars['showComments']->value && $_smarty_tpl->tpl_vars['post']->value->comments_enabled) {?>
        <span class="beesblog-comment-counter">
            <i class="icon icon-comments"></i>&nbsp;
            <a title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'0 Comments','mod'=>'beesblog'),$_smarty_tpl ) );?>
"
               href="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['postPath']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
#disqus_thread"
               data-disqus-identifier="<?php echo intval(((strtolower(('blog-').(Context::getContext()->language->iso_code))).('-')).($_smarty_tpl->tpl_vars['post']->value->id));?>
"
            >
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'0 Comments','mod'=>'beesblog'),$_smarty_tpl ) );?>

            </a>
        </span>
    <?php }?>
    <?php if ((isset($_smarty_tpl->tpl_vars['showViewed']->value)) && $_smarty_tpl->tpl_vars['showViewed']->value) {?>
        <i class="icon icon-eye-open"></i>
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>' views','mod'=>'beesblog'),$_smarty_tpl ) );?>
 (<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['post']->value->viewed, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
)
    <?php }?>
</div>
<?php }
}
