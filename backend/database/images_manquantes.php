<?php

/**
 * Retire du cours les illustrations dont le fichier n'existe pas — et les
 * remet quand il apparaît.
 *
 * Le problème traité : 70 des 77 balises <img> du cours pointaient vers des
 * fichiers absents de frontend/public/images/. Un apprenant voyait donc des
 * cadres cassés dans tous les chapitres POO. Le défaut était invisible côté
 * serveur : nginx fait retomber une URL inconnue sur le SPA (try_files … /
 * index.html), si bien qu'une image manquante répond 200 avec du text/html au
 * lieu d'un 404.
 *
 * Plutôt que de supprimer le HTML, chaque <figure> concernée est remplacée par
 * un commentaire HTML invisible pour l'apprenant :
 *
 *     <!-- illustration-a-produire: /images/module3-chap7/heritage-extends.png -->
 *
 * Le marqueur reste à l'emplacement exact où l'illustration doit revenir, et
 * database/images_retirees.json conserve de quoi reconstruire la figure à
 * l'identique — classes, style, alt, légende. Restaurer n'est donc pas une
 * réécriture, c'est un remplacement mécanique.
 *
 * Usage :
 *   php database/images_manquantes.php              retire (fichier absent)
 *   php database/images_manquantes.php --restaurer  remet (fichier présent)
 *   php database/images_manquantes.php --etat       ne modifie rien, liste
 *
 * Les deux sens sont idempotents. Après coup, régénérer l'export du contenu :
 *   php database/export_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$args = $argv ?? [];
$restaurer = in_array('--restaurer', $args, true);
$etatSeul = in_array('--etat', $args, true);

$racineWeb = dirname(__DIR__, 2) . '/frontend/public';
$journal = __DIR__ . '/images_retirees.json';

$pdo = Database::getConnection();

/** Reconstruit la figure d'origine à partir d'un enregistrement du journal. */
function rebatirFigure(array $r): string
{
    $attrsFigure = $r['figure_attrs'] !== '' ? ' ' . $r['figure_attrs'] : '';
    $attrsCaption = $r['caption_attrs'] !== '' ? ' ' . $r['caption_attrs'] : '';

    return sprintf(
        '<figure%s><img src="%s" alt="%s" /><figcaption%s>%s</figcaption></figure>',
        $attrsFigure,
        $r['src'],
        $r['alt'],
        $attrsCaption,
        $r['legende']
    );
}

/** Marqueur laissé à la place d'une illustration retirée. */
function marqueur(string $src): string
{
    return '<!-- illustration-a-produire: ' . $src . ' -->';
}

/**
 * Motif d'une <figure> illustrée.
 *
 * Les attributs sont décrits comme « tout sauf un chevron, OU une chaîne entre
 * guillemets » et non comme un simple [^>]* : plusieurs `alt` décrivent du code
 * PHP et contiennent donc un « > » — « $personne->nom intercepté par __set() ».
 * Un [^>]* s'arrête sur ce chevron-là et la figure échappe au traitement, en
 * silence. C'est ce qui a laissé passer deux images au premier essai.
 */
function motifFigure(): string
{
    $attrs = '(?:[^>"\']|"[^"]*"|\'[^\']*\')*';

    return '/<figure(' . $attrs . ')>\s*<img(' . $attrs . ')\/?>\s*'
        . '<figcaption(' . $attrs . ')>(.*?)<\/figcaption>\s*<\/figure>/is';
}

$enregistrements = file_exists($journal)
    ? (json_decode((string) file_get_contents($journal), true) ?: [])
    : [];

// Indexé par théorie + src, pour retrouver une figure précise.
$parCle = [];
foreach ($enregistrements as $r) {
    $parCle[$r['theorie_id'] . '|' . $r['src']] = $r;
}

$theories = $pdo->query(
    "SELECT t.id, t.title, t.content, c.title AS chapitre, m.title AS module, m.order_index AS rang
     FROM theories t
     JOIN chapitres c ON c.id = t.chapitre_id
     JOIN modules m ON m.id = c.module_id
     ORDER BY m.order_index, c.order_index, t.order_index"
)->fetchAll(PDO::FETCH_ASSOC);

$maj = $pdo->prepare('UPDATE theories SET content = :content WHERE id = :id');

$retirees = 0;
$restaurees = 0;
$enAttente = 0;
$detail = [];

echo $etatSeul
    ? "=== État des illustrations ===\n\n"
    : ($restaurer ? "=== Remise en place des illustrations ===\n\n" : "=== Retrait des illustrations sans fichier ===\n\n");

foreach ($theories as $t) {
    $contenu = $t['content'];
    $avant = $contenu;

    // --- Sens 1 : retirer les figures dont le fichier manque ---------------
    if (!$restaurer) {
        $contenu = preg_replace_callback(
            motifFigure(),
            function (array $m) use ($racineWeb, $t, &$parCle, &$retirees, &$detail, $etatSeul): string {
                if (!preg_match('/src=["\']([^"\']+)["\']/i', $m[2], $s)) {
                    return $m[0];
                }

                $src = $s[1];

                if (file_exists($racineWeb . $src)) {
                    return $m[0]; // le fichier est là, on ne touche à rien
                }

                preg_match('/alt=["\']([^"\']*)["\']/i', $m[2], $a);

                $retirees++;
                $detail[] = ['rang' => $t['rang'], 'module' => $t['module'], 'theorie' => $t['title'], 'src' => $src];

                if (!$etatSeul) {
                    $parCle[$t['id'] . '|' . $src] = [
                        'theorie_id' => (int) $t['id'],
                        'theorie' => $t['title'],
                        'chapitre' => $t['chapitre'],
                        'module' => $t['module'],
                        'rang_module' => (int) $t['rang'],
                        'src' => $src,
                        'alt' => $a[1] ?? '',
                        'legende' => trim($m[4]),
                        'figure_attrs' => trim($m[1]),
                        'caption_attrs' => trim($m[3]),
                    ];
                }

                return marqueur($src);
            },
            $contenu
        );
    }

    // --- Sens 2 : remettre les figures dont le fichier est apparu ----------
    if ($restaurer || $etatSeul) {
        $contenu = preg_replace_callback(
            '/<!--\s*illustration-a-produire:\s*([^\s>]+)\s*-->/i',
            function (array $m) use ($racineWeb, $t, $parCle, &$restaurees, &$enAttente, $etatSeul, $restaurer): string {
                $src = $m[1];
                $cle = $t['id'] . '|' . $src;

                if (!file_exists($racineWeb . $src)) {
                    $enAttente++;
                    return $m[0];
                }

                if (!isset($parCle[$cle])) {
                    // Fichier présent mais aucun enregistrement : on ne devine
                    // pas une légende, le marqueur reste et le dit.
                    $enAttente++;
                    return $m[0];
                }

                $restaurees++;

                return ($etatSeul && !$restaurer) ? $m[0] : rebatirFigure($parCle[$cle]);
            },
            $contenu
        );
    }

    if (!$etatSeul && $contenu !== $avant) {
        $maj->execute(['content' => $contenu, 'id' => $t['id']]);
    }
}

// --- Journal ---------------------------------------------------------------
if (!$etatSeul && !$restaurer && $retirees > 0) {
    $liste = array_values($parCle);
    usort($liste, fn(array $a, array $b): int => [$a['rang_module'], $a['src']] <=> [$b['rang_module'], $b['src']]);
    file_put_contents(
        $journal,
        json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n"
    );
}

// --- Rapport ---------------------------------------------------------------
if ($etatSeul) {
    printf("  %d illustration(s) sans fichier encore dans le contenu\n", $retirees);
    printf("  %d marqueur(s) en attente d'un fichier\n", $enAttente);
    printf("  %d marqueur(s) prêt(s) à être restauré(s)\n", $restaurees);
} elseif ($restaurer) {
    printf("  %d illustration(s) remise(s) en place\n", $restaurees);
    printf("  %d marqueur(s) encore en attente d'un fichier\n", $enAttente);
} else {
    $parModule = [];
    foreach ($detail as $d) {
        $parModule[$d['rang'] . ' — ' . $d['module']][] = $d['src'];
    }
    ksort($parModule, SORT_NATURAL);
    foreach ($parModule as $mod => $srcs) {
        printf("  %-42s %2d retirée(s)\n", mb_substr($mod, 0, 42), count($srcs));
    }
    printf("\n  Total : %d illustration(s) retirée(s)\n", $retirees);

    if ($retirees > 0) {
        printf("  Journal : database/%s\n", basename($journal));
        echo "\n  Les emplacements sont conservés en commentaire HTML. Une fois un\n";
        echo "  fichier déposé, le remettre en place avec :\n";
        echo "    php database/images_manquantes.php --restaurer\n";
    }
}

if (!$etatSeul) {
    echo "\n→ Penser à régénérer l'export : php database/export_content.php\n";
}
