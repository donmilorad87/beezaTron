<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:24:55
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\beesblog\views\templates\front\category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c94a77deb83_28999892',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f79cba23697a95325e66c3ab39ab37a68ce4dc2c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\beesblog\\views\\templates\\front\\category.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./post_list_item.tpl' => 1,
  ),
),false)) {
function content_616c94a77deb83_28999892 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'path', null, null);?>
	<a href="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['blogHome']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Blog','mod'=>'beesblog'),$_smarty_tpl ) );?>
</a>
	<?php if ($_smarty_tpl->tpl_vars['totalPostsOnThisPage']->value > 0) {?>
		<?php if ($_smarty_tpl->tpl_vars['category']->value->id) {?>
			<span class="navigation-pipe"><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['navigationPipe']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</span><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Category: %s','mod'=>'beesblog','sprintf'=>array($_smarty_tpl->tpl_vars['category']->value->title)),$_smarty_tpl ) );?>

		<?php } else { ?>
			<span class="navigation-pipe"><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['navigationPipe']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
</span><?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['category']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

        <?php }?>
	<?php }
$_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);
if ($_smarty_tpl->tpl_vars['totalPostsOnThisPage']->value <= 0) {?>
	<p class="error"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No posts','mod'=>'beesblog'),$_smarty_tpl ) );?>
</p>
<?php } else { ?>
	<?php if ((isset($_smarty_tpl->tpl_vars['showCategoryImage']->value)) && $_smarty_tpl->tpl_vars['showCategoryImage']->value && (isset($_smarty_tpl->tpl_vars['categoryImageUrl']->value)) && $_smarty_tpl->tpl_vars['categoryImageUrl']->value) {?>
		<div>
			<img class="img-responsive" alt="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['category']->value->title, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
" src="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['categoryImageUrl']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
			<em><?php echo $_smarty_tpl->tpl_vars['category']->value->description;?>
</em>
			<br />
			<br />
			<br />
			<br />
		</div>
	<?php }?>
	<div id="beesblog-category-list" class="block">
		<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
			<?php $_smarty_tpl->_subTemplateRender("file:./post_list_item.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('post'=>$_smarty_tpl->tpl_vars['post']->value), 0, true);
?>
		<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
	</div>
	<?php if ($_smarty_tpl->tpl_vars['totalPages']->value) {?>
		<div class="beesblog-category-pagination row">
			<div class="col-md-6 col-sm-6">
				<ul class="pagination">
					<?php
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable(null, $_smarty_tpl->isRenderingCache);$_smarty_tpl->tpl_vars['k']->step = 1;$_smarty_tpl->tpl_vars['k']->total = (int) ceil(($_smarty_tpl->tpl_vars['k']->step > 0 ? $_smarty_tpl->tpl_vars['totalPages']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['totalPages']->value)+1)/abs($_smarty_tpl->tpl_vars['k']->step));
if ($_smarty_tpl->tpl_vars['k']->total > 0) {
for ($_smarty_tpl->tpl_vars['k']->value = 1, $_smarty_tpl->tpl_vars['k']->iteration = 1;$_smarty_tpl->tpl_vars['k']->iteration <= $_smarty_tpl->tpl_vars['k']->total;$_smarty_tpl->tpl_vars['k']->value += $_smarty_tpl->tpl_vars['k']->step, $_smarty_tpl->tpl_vars['k']->iteration++) {
$_smarty_tpl->tpl_vars['k']->first = $_smarty_tpl->tpl_vars['k']->iteration === 1;$_smarty_tpl->tpl_vars['k']->last = $_smarty_tpl->tpl_vars['k']->iteration === $_smarty_tpl->tpl_vars['k']->total;?>
						<?php if ($_smarty_tpl->tpl_vars['k']->value === $_smarty_tpl->tpl_vars['pageNumber']->value) {?>
							<li><span class="page-active"><?php echo intval($_smarty_tpl->tpl_vars['k']->value);?>
</span></li>
						<?php } else { ?>
							<?php if (Validate::isLoadedObject($_smarty_tpl->tpl_vars['category']->value)) {?>
								<li>
									<a class="page-link" href="<?php echo mb_convert_encoding(htmlspecialchars(BeesBlog::getBeesBlogLink('beesblog_category_pagination',array('page'=>$_smarty_tpl->tpl_vars['k']->value,'cat_rewrite'=>$_smarty_tpl->tpl_vars['category']->value->link_rewrite)), ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
										<?php echo intval($_smarty_tpl->tpl_vars['k']->value);?>

									</a>
								</li>
							<?php } else { ?>
								<li>
									<a class="page-link" href="<?php echo mb_convert_encoding(htmlspecialchars(BeesBlog::getBeesBlogLink('beesblog_list_pagination',array('page'=>$_smarty_tpl->tpl_vars['k']->value)), ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
										<?php echo intval($_smarty_tpl->tpl_vars['k']->value);?>

									</a>
								</li>
							<?php }?>
						<?php }?>
					<?php }
}
?>
				</ul>
			</div>
			<div class="col-md-6 col-sm-6">
				<div class="beesblog-results"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Showing','mod'=>'beesblog'),$_smarty_tpl ) );?>
 <?php if ($_smarty_tpl->tpl_vars['start']->value !== 0) {
echo $_smarty_tpl->tpl_vars['start']->value;
} else { ?>1<?php }?> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'to','mod'=>'beesblog'),$_smarty_tpl ) );?>
 <?php if ($_smarty_tpl->tpl_vars['start']->value+$_smarty_tpl->tpl_vars['postsPerPage']->value >= $_smarty_tpl->tpl_vars['totalPosts']->value) {
echo intval($_smarty_tpl->tpl_vars['totalPosts']->value);
} else {
echo $_smarty_tpl->tpl_vars['start']->value+intval($_smarty_tpl->tpl_vars['postsPerPage']->value);
}?> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'of','mod'=>"beesblog"),$_smarty_tpl ) );?>
 <?php echo intval($_smarty_tpl->tpl_vars['totalPosts']->value);?>

					(<?php echo intval($_smarty_tpl->tpl_vars['totalPages']->value);?>
 <?php if (intval($_smarty_tpl->tpl_vars['totalPages']->value) === 1) {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Page','mod'=>'beesblog'),$_smarty_tpl ) );
} else {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Pages','mod'=>'beesblog'),$_smarty_tpl ) );
}?>)</div>
			</div>
		</div>
	<?php }
}
if ((isset($_smarty_tpl->tpl_vars['customCss']->value))) {?>
	<style>
		<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['customCss']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>

	</style>
<?php }
if ((isset($_smarty_tpl->tpl_vars['disqusUsername']->value)) && $_smarty_tpl->tpl_vars['disqusUsername']->value && $_smarty_tpl->tpl_vars['showComments']->value) {?>
	<?php echo '<script'; ?>
 id="dsq-count-scr" src="//<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['disqusUsername']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
.disqus.com/count.js" async><?php echo '</script'; ?>
>
<?php }
}
}
