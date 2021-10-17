<?php
/* Smarty version 3.1.34-dev-7, created on 2021-10-17 23:23:38
  from 'C:\xampp\htdocs\beezaTron\themes\niara\footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.34-dev-7',
  'unifunc' => 'content_616c945a8ed4f9_45130577',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '09523bd51fe5224c725f691b436eceaa3b34f796' => 
    array (
      0 => 'C:\\xampp\\htdocs\\beezaTron\\themes\\niara\\footer.tpl',
      1 => 1601370983,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_616c945a8ed4f9_45130577 (Smarty_Internal_Template $_smarty_tpl) {
if (!(isset($_smarty_tpl->tpl_vars['content_only']->value)) || !$_smarty_tpl->tpl_vars['content_only']->value) {?>
      </main>    <?php if ((isset($_smarty_tpl->tpl_vars['right_column_size']->value)) && !empty($_smarty_tpl->tpl_vars['right_column_size']->value)) {?>
      <aside id="right_column" class="col-xs-12 col-sm-<?php echo intval($_smarty_tpl->tpl_vars['right_column_size']->value);?>
" role="navigation complementary"><?php echo $_smarty_tpl->tpl_vars['HOOK_RIGHT_COLUMN']->value;?>
</aside>
    <?php }?>
    </div>  </div>
  <footer id="footer">

    <?php if ((isset($_smarty_tpl->tpl_vars['HOOK_FOOTER']->value))) {?>
      <div class="container">
        <div class="row"><?php echo $_smarty_tpl->tpl_vars['HOOK_FOOTER']->value;?>
</div>
      </div>
    <?php }?>

    <?php if (!empty($_smarty_tpl->tpl_vars['ctheme']->value['footer']['copyright']['display'])) {?>
      <div id="copyright-footer" role="contentinfo">
        <?php echo $_smarty_tpl->tpl_vars['ctheme']->value['footer']['copyright']['html'];?>

      </div>
    <?php }?>

  </footer>

<?php }
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['tpl_dir']->value)."./global.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>
</html>
<?php }
}
