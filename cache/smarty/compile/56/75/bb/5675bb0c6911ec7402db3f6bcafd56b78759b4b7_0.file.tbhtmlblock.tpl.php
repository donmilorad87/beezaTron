<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:38
  from 'C:\xampp\htdocs\beezaTron\modules\tbhtmlblock\views\templates\hook\tbhtmlblock.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c945a07ad47_51264219',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5675bb0c6911ec7402db3f6bcafd56b78759b4b7' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\modules\\tbhtmlblock\\views\\templates\\hook\\tbhtmlblock.tpl',
      1 => 1614695678,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c945a07ad47_51264219 (Smarty_Internal_Template $_smarty_tpl) {
?>
<!-- thirty bees HTML BLOCK -->
<?php if ($_smarty_tpl->tpl_vars['tbhtmlblock_blocks']->value) {?>
	<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['tbhtmlblock_blocks']->value, 'customblock');
$_smarty_tpl->tpl_vars['customblock']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['customblock']->value) {
$_smarty_tpl->tpl_vars['customblock']->do_else = false;
?>
		<?php echo $_smarty_tpl->tpl_vars['customblock']->value;?>

	<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}?>
<!-- /thirty bees HTML BLOCK  -->
<?php }
}
