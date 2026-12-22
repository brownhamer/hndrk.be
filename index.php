<?php #=========================================================================
$PATH_TO_ROOT = '.';
require_once($PATH_TO_ROOT.'/lib/base.php');
require_once($PATH_TO_ROOT.'/lib/html.php');
require_once($PATH_TO_ROOT.'/lib/vars.php');
require_once($PATH_TO_ROOT.'/lib/Parsedown.php');

#-------------------------------------------------------------------------------
$getpage = htmlspecialchars(getGet('page', 'hndrk'));
$usepage = is_readable($PATH_TO_ROOT.'/content/'.$getpage.'.md') ? $getpage : 'hndrk';
$tagpage = ($usepage == 'hndrk') ? "" : $hndrkpages[$usepage];

#-------------------------------------------------------------------------------
startHtmlPage($PATH_TO_ROOT, $hndrklinks['hndrk']['text'], $tagpage);

#============================================================================ ?>

<h1><?php echo textLink('hndrk'); ?></h1>
<h2><?php echo oneLiner(); ?></h2>

<div id="page">
<div id="sidebar">
    <div id="sidegray">
        <div id="navigation">
            <?php echo textLink('hndrk'); ?>
        </div>
    </div>
    <div id="guitarhandnotes">&#127928;&#129304;&#127900;</div>
</div>
<div id="content">
<?php
    if ($getpage != $usepage) {
        echo '<div id="pagenotfound">Page ['.$getpage.'] not found, using ['.$usepage.'] instead</div>'."\n";
    }

    $file = $PATH_TO_ROOT.'/content/'.$usepage.'.md';
    echo "\n".'<!-- start ['.$usepage.'] content from ['.$file.'] -->'."\n";
    $markdown = file_get_contents($file);
    $parsedown = new Parsedown();
    echo replacehndrklinks($parsedown->text($markdown));
    echo "\n".'<!-- end ['.$usepage.'] content from ['.$file.'] -->'."\n";
?>
</div>
</div>

<div id="footer">
    <div id="socials">
        <h3>hndrk</h3><br /><br />
        <?php echo textLink('mail'); ?> &raquo; Contact
    </div>
    <div id="sites">
        <h3>dgd</h3><br /><br />
        <?php echo textLink('alt0'); ?> &raquo; Ik
        &middot; <?php echo textLink('bob'); ?> &raquo; Band
        &middot; <?php echo textLink('dgt'); ?> &raquo; Rik &amp; Tim
        &middot; <?php echo textLink('nieklin'); ?> &raquo; Sandra
    </div>
</div>

<div id="by">
    <?php randomHtmlMusicSymbol(); ?> site by <?php echo textLink('alt0'); ?>
</div>

<?php #=========================================================================
endHtmlPage();

#============================================================================ ?>
