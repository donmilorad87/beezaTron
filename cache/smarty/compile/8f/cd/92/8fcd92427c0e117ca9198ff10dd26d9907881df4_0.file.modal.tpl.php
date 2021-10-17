<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:21:50
  from 'C:\xampp\htdocs\beezaTron\admin994c1my1f\themes\default\template\helpers\modules_list\modal.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c93ee4b6d98_30769458',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8fcd92427c0e117ca9198ff10dd26d9907881df4' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\admin994c1my1f\\themes\\default\\template\\helpers\\modules_list\\modal.tpl',
      1 => 1614757510,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c93ee4b6d98_30769458 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="modal fade" id="modules_list_container">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h3 class="modal-title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Recommended Modules and Services'),$_smarty_tpl ) );?>
</h3>
			</div>
			<div class="modal-body">
				<div id="modules_list_container_tab_modal" style="display:none;"></div>
				<div id="modules_list_loader"><i class="icon-refresh icon-spin"></i></div>
			</div>
		</div>
	</div>
</div>
<?php }
}
