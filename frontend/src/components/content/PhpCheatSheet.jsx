const SECTIONS = [
  {
    title: 'Bases',
    items: [
      { label: 'Variable', code: '$nom = "Alice";' },
      { label: 'Afficher', code: 'echo $nom;' },
      { label: 'Concaténer du texte', code: 'echo "Bonjour " . $nom;' },
      { label: 'Condition', code: 'if ($age >= 18) {\n    // ...\n}' },
      { label: 'Boucle', code: 'foreach ($items as $item) {\n    // ...\n}' },
    ],
  },
  {
    title: 'Classe',
    items: [
      { label: 'Déclarer une classe', code: 'class Livre {\n\n}' },
      { label: 'Propriété', code: 'public $titre;' },
      { label: 'Visibilité', code: 'public / protected / private' },
      { label: 'Constructeur', code: 'public function __construct($titre) {\n    $this->titre = $titre;\n}' },
      { label: 'Méthode', code: 'public function afficher() {\n    return $this->titre;\n}' },
      { label: 'Créer un objet', code: '$livre = new Livre("1984");' },
      { label: 'Appeler une méthode', code: '$livre->afficher();' },
      { label: 'Propriété/méthode statique', code: 'self::$compteur;\nself::maMethode();' },
    ],
  },
  {
    title: 'Héritage',
    items: [
      { label: 'Hériter d\'une classe', code: 'class Roman extends Livre {\n\n}' },
      { label: 'Appeler le parent', code: 'parent::__construct($titre);' },
      { label: 'Classe abstraite', code: 'abstract class Forme {\n    abstract public function surface();\n}' },
    ],
  },
  {
    title: 'Interfaces & Traits',
    items: [
      { label: 'Déclarer une interface', code: 'interface Payable {\n    public function payer();\n}' },
      { label: 'Implémenter une interface', code: 'class Facture implements Payable {\n\n}' },
      { label: 'Déclarer un trait', code: 'trait Loggable {\n    public function log($msg) {\n\n    }\n}' },
      { label: 'Utiliser un trait', code: 'class Commande {\n    use Loggable;\n}' },
    ],
  },
];

const PhpCheatSheet = ({ onClose }) => {
  return (
    <div className="cheat-sheet-overlay" onClick={onClose}>
      <div className="cheat-sheet-panel" onClick={(e) => e.stopPropagation()}>
        <div className="cheat-sheet-header">
          <h2>📎 Aide-mémoire PHP</h2>
          <button type="button" className="cheat-sheet-close" onClick={onClose} aria-label="Fermer">
            ✕
          </button>
        </div>

        <div className="cheat-sheet-content">
          {SECTIONS.map((section) => (
            <div key={section.title} className="cheat-sheet-section">
              <h3>{section.title}</h3>
              {section.items.map((item) => (
                <div key={item.label} className="cheat-sheet-item">
                  <span className="cheat-sheet-label">{item.label}</span>
                  <pre className="cheat-sheet-code">{item.code}</pre>
                </div>
              ))}
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

export default PhpCheatSheet;
