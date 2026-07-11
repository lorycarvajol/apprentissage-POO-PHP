/**
 * Traduit les erreurs PHP les plus fréquentes chez un débutant en explications
 * en français simple. Le message technique original est toujours conservé
 * (jamais caché) — cette fonction ajoute une explication, elle ne remplace rien.
 *
 * Le backend (CodeExecutionService) écrit les erreurs PHP (parse error,
 * fatal error, warning) dans la sortie standard, donc elles arrivent dans
 * `result.output`, pas dans `result.error` (réservé aux timeouts).
 */

const ERROR_PATTERNS = [
  {
    regex: /Parse error:\s*syntax error, unexpected token "([^"]+)"(?:, expecting "([^"]+)"(?:\s+or\s+"([^"]+)")?)?/,
    friendly: (m) => {
      if (m[2] === ',' || m[2] === ';' || m[3] === ';') {
        return `Il manque probablement un point-virgule (;) juste avant l'endroit indiqué — PHP a rencontré "${m[1]}" alors qu'il attendait la fin de l'instruction précédente.`;
      }
      return `Erreur de syntaxe : PHP ne s'attendait pas à voir "${m[1]}" à cet endroit. Vérifiez les accolades { }, parenthèses ( ) et points-virgules ; juste avant dans votre code.`;
    },
  },
  {
    regex: /Parse error:\s*syntax error, unexpected end of file/,
    friendly: () =>
      "Il manque une accolade fermante } quelque part : le fichier se termine avant que toutes les accolades ouvertes aient été refermées.",
  },
  {
    regex: /Warning: Undefined variable \$(\w+)/,
    friendly: (m) =>
      `La variable $${m[1]} est utilisée mais n'a jamais été définie avant. Vérifiez l'orthographe, ou créez-la avec $${m[1]} = ...; avant de l'utiliser.`,
  },
  {
    regex: /Uncaught Error: Undefined constant "(\w+)"/,
    friendly: (m) =>
      `PHP a lu "${m[1]}" comme si c'était une constante. C'est probablement une variable à laquelle vous avez oublié le symbole $ : essayez $${m[1]}.`,
  },
  {
    regex: /Uncaught Error: Call to undefined method (\S+)::(\w+)\(\)/,
    friendly: (m) =>
      `La méthode ${m[2]}() n'existe pas dans la classe ${m[1]}. Vérifiez l'orthographe de son nom, ou qu'elle est bien déclarée dans la classe.`,
  },
  {
    regex: /Uncaught Error: Class "([^"]+)" not found/,
    friendly: (m) =>
      `La classe ${m[1]} est introuvable. Vérifiez qu'elle est bien déclarée (class ${m[1]} { ... }) et que son nom est orthographié exactement de la même façon partout.`,
  },
  {
    regex: /Uncaught ArgumentCountError: Too few arguments to function (\S+)\(\),\s*(\d+)\s*passed.*?and (?:exactly|at least)\s*(\d+)\s*expected/,
    friendly: (m) =>
      `${m[1]}() attend ${m[3]} argument(s), mais seulement ${m[2]} lui a/ont été fourni(s) lors de l'appel. Vérifiez le nombre de valeurs passées entre les parenthèses.`,
  },
  {
    regex: /Uncaught DivisionByZeroError/,
    friendly: () => "Une division par zéro a été tentée. Vérifiez la valeur du dénominateur avant de diviser.",
  },
  {
    regex: /Uncaught TypeError: (.+?) in [^\n]*$/m,
    friendly: (m) => `Erreur de type : ${m[1]}. Vérifiez le type des valeurs que vous passez (texte, nombre, objet...).`,
  },
];

const TEMP_PATH_REGEX = /[A-Za-z]:\\[^\s:]*submission\.php|\/[^\s:]*submission\.php/g;

function cleanTechnical(raw) {
  return raw.replace(TEMP_PATH_REGEX, 'votre-code.php').trim();
}

/**
 * @param {string} rawOutput - le contenu de `result.output` renvoyé par l'API
 * @returns {{ friendly: string, technical: string } | null} null si ce n'est
 *   pas une erreur PHP reconnaissable (ex: sortie de programme normale mais incorrecte)
 */
export function translatePhpError(rawOutput) {
  if (!rawOutput || typeof rawOutput !== 'string') {
    return null;
  }

  if (!/(Parse error|Fatal error|Warning:|Uncaught)/.test(rawOutput)) {
    return null;
  }

  for (const pattern of ERROR_PATTERNS) {
    const match = rawOutput.match(pattern.regex);
    if (match) {
      return {
        friendly: pattern.friendly(match),
        technical: cleanTechnical(rawOutput),
      };
    }
  }

  return {
    friendly: "PHP a rencontré une erreur en exécutant votre code. Le détail technique ci-dessous peut vous aider à localiser la ligne concernée.",
    technical: cleanTechnical(rawOutput),
  };
}
