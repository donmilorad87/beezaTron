<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:24:06
  from 'C:\xampp\htdocs\beezaTron\adminZ\themes\default\template\controllers\preferences\helpers\options\options.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c9476b37732_82711575',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7ae329be6f9703fd79d4826921f3cf28cfeb1ae0' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\adminZ\\themes\\default\\template\\controllers\\preferences\\helpers\\options\\options.tpl',
      1 => 1614757510,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c9476b37732_82711575 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_685271756616c9476b2d479_63327198', "input");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "helpers/options/options.tpl");
}
/* {block "input"} */
class Block_685271756616c9476b2d479_63327198 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'input' => 
  array (
    0 => 'Block_685271756616c9476b2d479_63327198',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

	<?php if ($_smarty_tpl->tpl_vars['field']->value['type'] == 'disabled') {?>
		<?php echo $_smarty_tpl->tpl_vars['field']->value['disabled'];?>

	<?php } else { ?>
		<?php 
$_smarty_tpl->inheritance->callParent($_smarty_tpl, $this, '{$smarty.block.parent}');
?>

	<?php }
}
}
/* {/block "input"} */
}
