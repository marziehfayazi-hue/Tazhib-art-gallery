<?php
require_once __DIR__.'/lang.php';
function clean_rich_description(string $html): string {
    if (trim($html) === '') return '';
    if (!class_exists('DOMDocument')) return nl2br(htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    $dom = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8"?><div id="rich-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
    libxml_clear_errors(); libxml_use_internal_errors($previous);
    $root = $dom->getElementById('rich-root');
    if (!$root) return '';
    $allowed = ['div','p','br','strong','b','em','i','u','ul','ol','li','span'];
    $clean = function($node) use (&$clean, $dom, $allowed) {
        for ($child = $node->firstChild; $child;) {
            $next = $child->nextSibling;
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (!in_array($tag, $allowed, true)) {
                    while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                    $node->removeChild($child);
                } else {
                    $style = '';
                    if ($tag === 'span') {
                        $raw = $child->getAttribute('style');
                        foreach (explode(';', $raw) as $decl) {
                            if (!str_contains($decl, ':')) continue;
                            [$prop,$val] = array_map('trim', explode(':', $decl, 2));
                            if ($prop === 'color' && preg_match('/^(#[0-9a-f]{3,8}|[a-z]{3,20}|rgba?\\([0-9.,% ]+\\))$/i', $val)) $style .= 'color:'.$val.';';
                            if ($prop === 'font-size' && preg_match('/^(8|9|1[0-9]|2[0-8]|3[0-6])px$/', $val)) $style .= 'font-size:'.$val.';';
                            $fontName = trim($val, " " . chr(34) . chr(39));
                            if ($prop === 'font-family' && preg_match('/^(Georgia|Arial|Tahoma|Verdana|Times New Roman)$/i', $fontName)) $style .= 'font-family:'.$fontName.';';
                        }
                    }
                    while ($child->attributes->length) $child->removeAttributeNode($child->attributes->item(0));
                    if ($style !== '') $child->setAttribute('style', $style);
                    $clean($child);
                }
            } elseif (!($child instanceof DOMText) && !($child instanceof DOMComment)) {
                $node->removeChild($child);
            }
            $child = $next;
        }
    };
    $clean($root);
    $result = '';
    foreach ($root->childNodes as $child) $result .= $dom->saveHTML($child);
    return $result;
}


function current_user(): ?array { if (empty($_SESSION['user_id'])) return null; return ['id'=>(int)$_SESSION['user_id'],'name'=>(string)($_SESSION['user_name']??''),'email'=>(string)($_SESSION['user_email']??'')]; }
function require_user(): void { if (empty($_SESSION['user_id'])) { $return=rawurlencode($_SERVER['REQUEST_URI']??'index.php'); header('Location: login.php?return='.$return); exit; } }
function record_page_view(): void { global $pdo; static $done=false; if($done || !isset($pdo) || !($pdo instanceof PDO)) return; $done=true; $rawPath=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH) ?: '/'; $path=basename(rtrim($rawPath,'/')); if($path==='' || !str_contains($path,'.')) $path='index.php'; if(str_starts_with($path,'admin') || in_array($path,['login.php','register.php','logout.php','favorite-toggle.php'],true)) return; try { $uid=isset($_SESSION['user_id'])?(int)$_SESSION['user_id']:null; $q=$pdo->prepare('INSERT INTO page_views(page_path,user_id) VALUES(?,?)'); $q->execute([$path,$uid]); } catch(Throwable $e) { /* analytics must never break public pages */ } }
function public_csrf_token(){ if(empty($_SESSION['public_csrf'])) $_SESSION['public_csrf']=bin2hex(random_bytes(32)); return $_SESSION['public_csrf']; }
function public_csrf_field(){ return '<input type="hidden" name="public_csrf" value="'.e(public_csrf_token()).'">'; }
function verify_public_csrf(){ $v=$_POST['public_csrf']??''; if(!is_string($v)||!hash_equals(public_csrf_token(),$v)){ http_response_code(403); exit('Invalid form submission. Refresh the page and try again.'); } }
function site_header($active='') { global $lang,$isRtl,$pdo; record_page_view(); $user=current_user(); ?>
<!doctype html><html lang="<?=e($lang)?>" dir="<?=$isRtl?'rtl':'ltr'?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>TAZHIB | <?=e(t($active ?: 'home'))?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="stylesheet.css"><link rel="stylesheet" href="multilingual.css"></head><body>
<header class="site-header"><nav class="navbar navbar-expand-lg navbar-dark container py-3"><a class="navbar-brand brand-mark" href="index.php">TAZHIB<span><?=e(t('tagline'))?></span></a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse justify-content-end" id="mainNav"><ul class="navbar-nav align-items-lg-center gap-lg-2"><li class="nav-item"><a class="nav-link <?=$active==='home'?'active':''?>" href="index.php"><?=e(t('home'))?></a></li><li class="nav-item"><a class="nav-link <?=$active==='about'?'active':''?>" href="abouttazhib.php"><?=e(t('about'))?></a></li><li class="nav-item"><a class="nav-link <?=$active==='gallery'?'active':''?>" href="gallery.php"><?=e(t('gallery'))?></a></li><li class="nav-item"><a class="nav-link <?=$active==='contact'?'active':''?>" href="contactus.php"><?=e(t('contact'))?></a></li><?php if($user):?><li class="nav-item"><a class="nav-link" href="favorites.php"><?=e(t('favorites'))?></a></li><li class="nav-item"><form method="post" action="logout.php" class="m-0"><?=public_csrf_field()?><button class="nav-link border-0 bg-transparent" type="submit"><?=e(t('logout'))?></button></form></li><?php else:?><li class="nav-item"><a class="nav-link" href="login.php"><?=e(t('login'))?></a></li><li class="nav-item"><a class="nav-link" href="register.php"><?=e(t('register'))?></a></li><?php endif;?></ul><div class="language-switch ms-lg-3 mt-3 mt-lg-0"><a class="<?= $lang==='de'?'selected':''?>" href="<?=e(lang_url('de'))?>">DE</a><a class="<?= $lang==='en'?'selected':''?>" href="<?=e(lang_url('en'))?>">EN</a><a class="<?= $lang==='fa'?'selected':''?>" href="<?=e(lang_url('fa'))?>">فا</a></div></div></nav></header>
<?php }
function site_footer(){ ?> <footer class="site-footer mt-5"><div class="container text-center py-5"><div class="footer-brand">TAZHIB</div><p class="mb-3"><?=e(t('footer'))?></p><div class="footer-links d-flex justify-content-center flex-wrap gap-4 mb-4"><a href="index.php"><?=e(t('home'))?></a><a href="abouttazhib.php"><?=e(t('about'))?></a><a href="gallery.php"><?=e(t('gallery'))?></a><a href="contactus.php"><?=e(t('contact'))?></a></div><small>© <?=date('Y')?> Tazhib. Educational website project.</small></div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="assets/site-enhancements.js"></script></body></html><?php }
