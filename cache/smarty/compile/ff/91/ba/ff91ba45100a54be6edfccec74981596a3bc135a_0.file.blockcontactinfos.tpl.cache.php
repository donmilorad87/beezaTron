<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:37
  from 'C:\xampp\htdocs\beezaTron\themes\niara\modules\blockcontactinfos\blockcontactinfos.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c9459ebb779_77836996',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ff91ba45100a54be6edfccec74981596a3bc135a' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\modules\\blockcontactinfos\\blockcontactinfos.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c9459ebb779_77836996 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\beezaTron\\vendor\\smarty\\smarty\\libs\\plugins\\function.mailto.php','function'=>'smarty_function_mailto',),));
$_smarty_tpl->compiled->nocache_hash = '1880336336616c9459e466a2_95703149';
?>
<section id="blockcontactinfos" class="col-xs-12 col-sm-3">
  <h2 class="footer-title section-title-footer"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Store Information','mod'=>'blockcontactinfos'),$_smarty_tpl ) );?>
</h2>
  <address>
    <ul class="list-unstyled">
      <?php if (!empty($_smarty_tpl->tpl_vars['blockcontactinfos_company']->value)) {?>
        <li>
          <b><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['blockcontactinfos_company']->value, ENT_QUOTES, 'UTF-8', true);?>
</b>
        </li>
      <?php }?>
      <?php if (!empty($_smarty_tpl->tpl_vars['blockcontactinfos_address']->value)) {?>
        <li>
          <?php echo nl2br(htmlspecialchars($_smarty_tpl->tpl_vars['blockcontactinfos_address']->value, ENT_QUOTES, 'UTF-8', true));?>

        </li>
      <?php }?>
      <?php if (!empty($_smarty_tpl->tpl_vars['blockcontactinfos_phone']->value)) {?>
        <li>
          <i class="icon icon-phone"></i>
          <a href="tel:<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['blockcontactinfos_phone']->value, ENT_QUOTES, 'UTF-8', true);?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['blockcontactinfos_phone']->value, ENT_QUOTES, 'UTF-8', true);?>
</a>
        </li>
      <?php }?>
      <?php if (!empty($_smarty_tpl->tpl_vars['blockcontactinfos_email']->value)) {?>
        <li>
          <i class="icon icon-envelope-alt"></i>
          <?php echo smarty_function_mailto(array('address'=>htmlspecialchars($_smarty_tpl->tpl_vars['blockcontactinfos_email']->value, ENT_QUOTES, 'UTF-8', true),'encode'=>"hex"),$_smarty_tpl);?>

        </li>
      <?php }?>
    </ul>
  </address>
</section>
<?php }
}
