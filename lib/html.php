<?php #=========================================================================

#-------------------------------------------------------------------------------
function startHtmlPage($ptr, $title, $line) {
	$tagline = ($line == '') ? "" : " - " . $line;
    echo '<!DOCTYPE HTML>'."\n";
    echo '<html>'."\n";
    echo '<head>'."\n";
    echo '<title>'.$title.$tagline.'</title>'."\n";
    echo '<link rel="stylesheet" type="text/css" href="'.$ptr.'/style/main.css">'."\n";
	echo '<style type="text/css">'."\n";
	echo 'body { background-image: url("'.$ptr.'/images/hndrk.png"); }'."\n";
	echo '</style>'."\n";
	echo '<!-- ****** Start: Logolig favicons (https://github.com/nabbisen/logolig) ****** -->'."\n";
	echo '<link rel="shortcut icon" href="./favicon.ico">'."\n";
	echo '<link rel="icon" type="image/svg+xml" href="'.$ptr.'/images/logilig/favicon.svg">'."\n";
	echo '<link rel="icon" href="'.$ptr.'/images/logilig/favicon.ico" sizes="any">'."\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="'.$ptr.'/images/logilig/favicon-16.png">'."\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="'.$ptr.'/images/logilig/favicon-32.png">'."\n";
	echo '<link rel="icon" type="image/png" sizes="48x48" href="'.$ptr.'/images/logilig/favicon-48.png">'."\n";
	echo '<link rel="icon" type="image/png" sizes="96x96" href="'.$ptr.'/images/logilig/favicon-96.png">'."\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="'.$ptr.'/images/logilig/favicon-192.png">'."\n";
	echo '<link rel="icon" type="image/png" sizes="512x512" href="'.$ptr.'/images/logilig/favicon-512.png">'."\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="'.$ptr.'/images/logilig/apple-touch-icon.png">'."\n";
	echo '<!-- ****** End: Logolig favicons (https://github.com/nabbisen/logolig) ****** -->'."\n";
	echo '</head>'."\n";
    echo '<body>'."\n";
}

#-------------------------------------------------------------------------------
function textLink($key, $txt = '', $urladd = '') {
	global $hndrklinks;
	$url  = $hndrklinks[$key]['url'];
	$text = ($txt == '') ? $hndrklinks[$key]['text'] : $txt;
	return '<a href="'.$url.$urladd.'">'.$text.'</a>';
}

#-------------------------------------------------------------------------------
function imageLink($url, $alt, $src) {
	return '<a href="'.$url.'"><img alt="'.$alt.'" src="'.$src.'" /></a>';
}

#-------------------------------------------------------------------------------
function pageLink($key) {
	global $hndrkpages;
	return textlink('hndrk', $hndrkpages[$key], '/?page='.$key);
}

#-------------------------------------------------------------------------------
function iconLink($key) {
	global $hndrklinks;
	$url  = $hndrklinks[$key]['url'];
	$text = $hndrklinks[$key]['text'];
	$icon = $hndrklinks[$key]['icon'];
	return imageLink($url, $text, $icon, 'icon');
}

#-------------------------------------------------------------------------------
function replacehndrklinks($text) {
	global $hndrklinks;
	foreach ($hndrklinks as $key => $value) {
		$pattern = '/\[HNDRKLINK_'.$key.'\]/';
		$replace = textlink($key);
		$text = preg_replace($pattern, $replace, $text);
	}

	global $hndrkpages;
	foreach ($hndrkpages as $key => $value) {
		$pattern = '/\[HNDRKPAGE_'.$key.'\]/';
		$replace = pageLink($key);
		$text = preg_replace($pattern, $replace, $text);
	}

	return $text;
}

#-------------------------------------------------------------------------------
function xLiners($file, $amount) {
    global $PATH_TO_ROOT;

	$lines = file($PATH_TO_ROOT.'/data/'.$file.'.txt');
	shuffle($lines);
	$lines = array_slice($lines, 0, $amount);

	$kv = array();
	foreach ($lines as $line) {
		$parts     = explode('>', $line);
		$url       = trim($parts[0]);
		$line      = htmlentities(trim($parts[1]));
		$kv[$line] = trim($url);
	}
	ksort($kv, SORT_STRING|SORT_FLAG_CASE);

	$lines = array();
	foreach ($kv as $line => $url) {
		if ($url == "") {
			$lines[] = $line;
		}
		else {
			$lines[] = "<a href=\"$url\">$line</a>";
		}
	}

	return $lines;
}

#-------------------------------------------------------------------------------
function oneLiner() {
    $lines = xLiners('oneliners', 1);
	return $lines[0];
}

#-------------------------------------------------------------------------------
function randomHtmlMusicSymbol() {
	$symbols = array('&#9833;', '&#9834;', '&#9835;', '&#9836;', '&#9837;', '&#9838;', '&#9839;');
    echo $symbols[array_rand($symbols)];
}

#-------------------------------------------------------------------------------
function endHtmlPage() {
    echo '</body>'."\n";
    echo '</html>'."\n";
}


#============================================================================ ?>
