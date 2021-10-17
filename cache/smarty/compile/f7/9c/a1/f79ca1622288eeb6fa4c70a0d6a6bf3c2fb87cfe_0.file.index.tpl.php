<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:38
  from 'C:\xampp\htdocs\beezaTron\themes\niara\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c945a0e6e38_34665271',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f79ca1622288eeb6fa4c70a0d6a6bf3c2fb87cfe' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\index.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c945a0e6e38_34665271 (Smarty_Internal_Template $_smarty_tpl) {
if (!empty($_smarty_tpl->tpl_vars['HOOK_HOME_TAB']->value)) {?>
  <ul id="home-page-tabs" class="nav nav-tabs">
    <?php echo $_smarty_tpl->tpl_vars['HOOK_HOME_TAB']->value;?>

  </ul>
<?php }?>

<?php if (!empty($_smarty_tpl->tpl_vars['HOOK_HOME_TAB_CONTENT']->value)) {?>
  <div class="tab-content">
    <?php echo $_smarty_tpl->tpl_vars['HOOK_HOME_TAB_CONTENT']->value;?>

  </div>
<?php }?>

<?php if (!empty($_smarty_tpl->tpl_vars['HOOK_HOME']->value)) {?>
  <div class="row">
    <?php echo $_smarty_tpl->tpl_vars['HOOK_HOME']->value;?>

  </div>
<?php }
}
}
