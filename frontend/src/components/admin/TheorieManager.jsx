import { useState, useEffect } from 'react';
import { getChapitres, getTheories } from '../../services/contentService';
import { createTheorie, updateTheorie, deleteTheorie } from '../../services/adminService';
import Editor from '@monaco-editor/react';
import '../../styles/Editor.css';

const TheorieManager = () => {
  const [theories, setTheories] = useState([]);
  const [chapitres, setChapitres] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showEditor, setShowEditor] = useState(false);
  const [editingTheorie, setEditingTheorie] = useState(null);
  const [formData, setFormData] = useState({
    chapitre_id: '',
    title: '',
    content: '',
    order_index: '',
    estimated_time: ''
  });
  const [message, setMessage] = useState({ type: '', text: '' });
  const [showPreview, setShowPreview] = useState(false);
  const [previewWindow, setPreviewWindow] = useState(null);
  const [editorRef, setEditorRef] = useState(null);

  useEffect(() => {
    fetchData();
  }, []);

  // Module du chapitre en cours d'édition, pour surligner la bonne entrée
  // dans la sidebar de la preview (même composant SidebarNavigation que sur
  // la vraie page).
  const currentModuleId = chapitres.find((c) => c.id === formData.chapitre_id)?.module_id ?? null;

  // Envoyer les mises à jour du contenu vers la fenêtre de preview
  useEffect(() => {
    if (previewWindow && !previewWindow.closed && formData.content) {
      previewWindow.postMessage({
        type: 'PREVIEW_UPDATE',
        content: formData.content,
        title: formData.title || 'Aperçu',
        moduleId: currentModuleId
      }, window.location.origin);
    }
  }, [formData.content, formData.title, previewWindow, currentModuleId]);

  // Renvoyer immédiatement le contenu courant dès que la fenêtre de preview
  // signale qu'elle est montée, plutôt que de deviner via un polling à durée fixe
  // (qui peut louper la fenêtre si elle met plus de 2s à charger, ex: premier
  // démarrage de Vite).
  useEffect(() => {
    const handlePreviewReady = (event) => {
      if (event.data?.type === 'PREVIEW_READY' && previewWindow && !previewWindow.closed) {
        previewWindow.postMessage({
          type: 'PREVIEW_UPDATE',
          content: formData.content,
          title: formData.title || 'Aperçu',
          moduleId: currentModuleId
        }, window.location.origin);
      }
    };

    window.addEventListener('message', handlePreviewReady);
    return () => window.removeEventListener('message', handlePreviewReady);
  }, [previewWindow, formData.content, formData.title, currentModuleId]);

  const fetchData = async () => {
    try {
      setLoading(true);
      const [theoriesResponse, chapitresResponse] = await Promise.all([
        getTheories(),
        getChapitres(false)
      ]);
      setTheories(theoriesResponse.theories || []);
      setChapitres(chapitresResponse.chapitres || []);
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: 'Erreur lors du chargement des données' });
    } finally {
      setLoading(false);
    }
  };

  const handleOpenEditor = (theorie = null) => {
    if (theorie) {
      setEditingTheorie(theorie);
      setFormData({
        chapitre_id: theorie.chapitre_id,
        title: theorie.title,
        content: theorie.content || '',
        order_index: theorie.order_index,
        estimated_time: theorie.estimated_time || ''
      });
    } else {
      setEditingTheorie(null);
      setFormData({
        chapitre_id: chapitres.length > 0 ? chapitres[0].id : '',
        title: '',
        content: '',
        order_index: theories.length + 1,
        estimated_time: ''
      });
    }
    setShowEditor(true);
    setMessage({ type: '', text: '' });
  };

  const handleCloseEditor = () => {
    if (window.confirm('Êtes-vous sûr de vouloir fermer ? Les modifications non sauvegardées seront perdues.')) {
      // Fermer la fenêtre de preview si elle est ouverte
      if (previewWindow && !previewWindow.closed) {
        previewWindow.close();
      }
      setShowEditor(false);
      setEditingTheorie(null);
      setFormData({ chapitre_id: '', title: '', content: '', order_index: '', estimated_time: '' });
      setShowPreview(false);
      setPreviewWindow(null);
      setEditorRef(null);
    }
  };

  const handleOpenPreviewWindow = () => {
    // Si la fenêtre existe déjà et n'est pas fermée, la mettre au premier plan
    if (previewWindow && !previewWindow.closed) {
      previewWindow.focus();
      return;
    }

    // Ouvrir une nouvelle fenêtre de preview
    const width = 1200;
    const height = 800;
    const left = window.screenX + (window.outerWidth - width) / 2;
    const top = window.screenY + (window.outerHeight - height) / 2;

    const newWindow = window.open(
      '/preview',
      'preview',
      `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
    );

    // window.open renvoie null (ou une fenêtre déjà fermée) si le navigateur
    // bloque le popup — sans ce contrôle, l'échec est silencieux et donne
    // l'impression que la preview "ne se synchronise pas".
    if (!newWindow || newWindow.closed || typeof newWindow.closed === 'undefined') {
      alert('La fenêtre de preview a été bloquée par le navigateur. Autorisez les popups pour ce site puis réessayez.');
      return;
    }

    setPreviewWindow(newWindow);

    // Le contenu initial est envoyé dès réception du message PREVIEW_READY
    // (voir le useEffect dédié). On surveille juste ici la fermeture manuelle
    // de la fenêtre pour réinitialiser l'état côté admin.
    const checkClosed = setInterval(() => {
      if (newWindow.closed) {
        clearInterval(checkClosed);
        setPreviewWindow(null);
      }
    }, 500);
  };

  const insertImageTemplate = (type) => {
    const templates = {
      simple: '<figure class="theory-image size-medium">\n  <img src="/images/module1-chap1/nom-image.png" alt="Description de l\'image" />\n  <figcaption>Légende de l\'image</figcaption>\n</figure>',
      small: '<figure class="theory-image size-small">\n  <img src="/images/module1-chap1/nom-image.png" alt="Description" />\n  <figcaption>Légende</figcaption>\n</figure>',
      large: '<figure class="theory-image size-large">\n  <img src="/images/module1-chap1/nom-image.png" alt="Description" />\n  <figcaption>Légende</figcaption>\n</figure>',
      highlight: '<div class="image-highlight">\n  <figure>\n    <img src="/images/module1-chap1/nom-image.png" alt="Description importante" />\n    <figcaption>Image importante avec fond coloré</figcaption>\n  </figure>\n</div>',
      sideBySide: '<div class="theory-images-row">\n  <figure>\n    <img src="/images/module1-chap1/image1.png" alt="Description 1" />\n    <figcaption>Légende image 1</figcaption>\n  </figure>\n  <figure>\n    <img src="/images/module1-chap1/image2.png" alt="Description 2" />\n    <figcaption>Légende image 2</figcaption>\n  </figure>\n</div>',
      grid: '<div class="theory-image-grid">\n  <figure>\n    <img src="/images/module1-chap1/image1.png" alt="Description 1" />\n    <figcaption>Légende 1</figcaption>\n  </figure>\n  <figure>\n    <img src="/images/module1-chap1/image2.png" alt="Description 2" />\n    <figcaption>Légende 2</figcaption>\n  </figure>\n  <figure>\n    <img src="/images/module1-chap1/image3.png" alt="Description 3" />\n    <figcaption>Légende 3</figcaption>\n  </figure>\n</div>',
      float: '<img src="/images/module1-chap1/nom-image.png" alt="Description" class="float-left" />\n<p>Votre texte continue à côté de l\'image...</p>\n<div class="clear"></div>',
      codeBlock: '<pre><code class="language-php">\n<?php\n// Votre code PHP ici\nclass Example {\n    // ...\n}\n?>\n</code></pre>',
      paragraph: '<p>Votre paragraphe ici...</p>',
      heading: '<h3>Titre de section</h3>',
      list: '<ul>\n  <li>Élément 1</li>\n  <li>Élément 2</li>\n  <li>Élément 3</li>\n</ul>'
    };

    const template = templates[type];
    if (template && editorRef) {
      // Insérer à la position du curseur
      const position = editorRef.getPosition();
      const range = {
        startLineNumber: position.lineNumber,
        startColumn: position.column,
        endLineNumber: position.lineNumber,
        endColumn: position.column
      };

      editorRef.executeEdits('insert-template', [{
        range: range,
        text: '\n\n' + template + '\n\n'
      }]);

      // Mettre à jour le state avec le nouveau contenu
      const newContent = editorRef.getValue();
      setFormData({ ...formData, content: newContent });

      // Mettre le focus sur l'éditeur
      editorRef.focus();
    } else if (template && !editorRef) {
      // Fallback si l'éditeur n'est pas encore monté
      setFormData({ ...formData, content: formData.content + '\n\n' + template + '\n\n' });
    }
  };

  const saveTheorie = async (closeAfter) => {
    if (!formData.chapitre_id) {
      setMessage({ type: 'error', text: 'Veuillez sélectionner un chapitre' });
      return;
    }

    try {
      if (editingTheorie) {
        await updateTheorie(editingTheorie.id, formData);
        setMessage({ type: 'success', text: 'Théorie mise à jour avec succès' });
      } else {
        const result = await createTheorie(formData);
        setMessage({ type: 'success', text: 'Théorie créée avec succès' });
        // Bascule en mode édition pour pouvoir continuer sans tout perdre
        if (result.theorie) {
          setEditingTheorie(result.theorie);
        }
      }

      if (closeAfter) {
        setShowEditor(false);
        setEditingTheorie(null);
        setFormData({ chapitre_id: '', title: '', content: '', order_index: '', estimated_time: '' });
      }
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    await saveTheorie(true);
  };

  const handleSaveWithoutClosing = async () => {
    await saveTheorie(false);
  };

  const handleDelete = async (id) => {
    if (!window.confirm('Êtes-vous sûr de vouloir supprimer cette théorie ?')) {
      return;
    }

    try {
      await deleteTheorie(id);
      setMessage({ type: 'success', text: 'Théorie supprimée avec succès' });
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const getChapitreName = (chapitreId) => {
    const chapitre = chapitres.find(c => c.id === chapitreId);
    return chapitre ? chapitre.title : 'Chapitre inconnu';
  };

  if (loading) {
    return <div style={{ textAlign: 'center', padding: '40px' }}><div className="spinner"></div></div>;
  }

  // Fullscreen Editor View
  if (showEditor) {
    return (
      <div className="fullscreen-editor">
        <div className="editor-header">
          <div className="editor-header-left">
            <h2>{editingTheorie ? 'Modifier la théorie' : 'Nouvelle théorie'}</h2>
            {editingTheorie && <span className="editor-id">ID: {editingTheorie.id}</span>}
          </div>
          <div className="editor-header-right">
            <button
              type="button"
              className="btn btn-sm btn-secondary"
              onClick={() => setShowPreview(!showPreview)}
            >
              {showPreview ? '👁️ Masquer preview' : '👁️ Voir preview'}
            </button>
            <button
              type="button"
              className="btn btn-sm btn-primary"
              onClick={handleOpenPreviewWindow}
            >
              🪟 Ouvrir preview dans nouvelle fenêtre
            </button>
            <button
              type="button"
              className="btn btn-sm btn-secondary"
              onClick={handleCloseEditor}
            >
              ✕ Fermer
            </button>
          </div>
        </div>

        {message.text && (
          <div className={`alert alert-${message.type}`} style={{ margin: '20px', marginBottom: 0 }}>
            {message.text}
          </div>
        )}

        <form onSubmit={handleSubmit} className="editor-form">
          <div className="editor-sidebar">
            <div className="editor-sidebar-section">
              <h3>Informations</h3>

              <div className="form-group">
                <label className="form-label">Chapitre *</label>
                <select
                  className="form-control"
                  value={formData.chapitre_id}
                  onChange={(e) => setFormData({ ...formData, chapitre_id: parseInt(e.target.value) })}
                  required
                >
                  <option value="">Sélectionnez un chapitre</option>
                  {chapitres.map((chapitre) => (
                    <option key={chapitre.id} value={chapitre.id}>
                      {chapitre.title}
                    </option>
                  ))}
                </select>
              </div>

              <div className="form-group">
                <label className="form-label">Titre *</label>
                <input
                  type="text"
                  className="form-control"
                  value={formData.title}
                  onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                  required
                  placeholder="Titre de la théorie"
                />
              </div>

              <div className="form-group">
                <label className="form-label">Ordre d'affichage *</label>
                <input
                  type="number"
                  className="form-control"
                  value={formData.order_index}
                  onChange={(e) => setFormData({ ...formData, order_index: parseInt(e.target.value) })}
                  required
                  min="1"
                />
              </div>

              <div className="form-group">
                <label className="form-label">Temps estimé (min)</label>
                <input
                  type="number"
                  className="form-control"
                  value={formData.estimated_time}
                  onChange={(e) => setFormData({ ...formData, estimated_time: parseInt(e.target.value) })}
                  min="1"
                  placeholder="15"
                />
              </div>
            </div>

            <div className="editor-sidebar-section">
              <h3>Insérer</h3>

              <div className="insert-buttons">
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('heading')}>
                  📝 Titre
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('paragraph')}>
                  📄 Paragraphe
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('list')}>
                  📋 Liste
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('codeBlock')}>
                  💻 Code PHP
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('simple')}>
                  🖼️ Image
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('highlight')}>
                  ⭐ Image valeur
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('sideBySide')}>
                  ↔️ 2 Images
                </button>
                <button type="button" className="btn btn-sm btn-block" onClick={() => insertImageTemplate('grid')}>
                  ⊞ Grille images
                </button>
              </div>
            </div>

            <div className="editor-actions">
              <button
                type="button"
                className="btn btn-secondary btn-block"
                onClick={handleSaveWithoutClosing}
              >
                💾 Enregistrer
              </button>
              <button type="submit" className="btn btn-primary btn-block">
                ✅ {editingTheorie ? 'Enregistrer et fermer' : 'Créer'}
              </button>
            </div>
          </div>

          <div className="editor-main">
            <div className="editor-main-header">
              <label className="form-label">Contenu HTML *</label>
              <span className="editor-hint">Utilisez les boutons à gauche pour insérer du contenu</span>
            </div>

            <div className="monaco-wrapper">
              <Editor
                height="100%"
                defaultLanguage="html"
                value={formData.content}
                onChange={(value) => setFormData({ ...formData, content: value || '' })}
                onMount={(editor) => setEditorRef(editor)}
                theme="vs-dark"
                options={{
                  minimap: { enabled: false },
                  fontSize: 14,
                  lineNumbers: 'on',
                  wordWrap: 'on',
                  automaticLayout: true,
                  scrollBeyondLastLine: false,
                  formatOnPaste: true,
                  formatOnType: true
                }}
              />
            </div>
          </div>

          {showPreview && (
            <div className="editor-preview">
              <div className="editor-preview-header">
                <h3>Aperçu</h3>
              </div>
              <div className="editor-preview-content theory-content" dangerouslySetInnerHTML={{ __html: formData.content }} />
            </div>
          )}
        </form>
      </div>
    );
  }

  // List View
  return (
    <div>
      <div className="manager-header">
        <h2>Gestion des Théories</h2>
        <button className="btn btn-primary" onClick={() => handleOpenEditor()}>
          + Nouvelle Théorie
        </button>
      </div>

      {message.text && (
        <div className={`alert alert-${message.type}`}>
          {message.text}
        </div>
      )}

      {theories.length === 0 ? (
        <div className="empty-state">
          <h3>Aucune théorie</h3>
          <p>Commencez par créer votre première théorie</p>
        </div>
      ) : (
        <table className="admin-table">
          <thead>
            <tr>
              <th>Ordre</th>
              <th>Chapitre</th>
              <th>Titre</th>
              <th>Temps estimé</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {theories.map((theorie) => (
              <tr key={theorie.id}>
                <td>{theorie.order_index}</td>
                <td><strong>{getChapitreName(theorie.chapitre_id)}</strong></td>
                <td><strong>{theorie.title}</strong></td>
                <td>{theorie.estimated_time ? `${theorie.estimated_time} min` : '-'}</td>
                <td>
                  <div className="admin-table-actions">
                    <button
                      className="btn btn-sm btn-secondary"
                      onClick={() => handleOpenEditor(theorie)}
                    >
                      Modifier
                    </button>
                    <button
                      className="btn btn-sm btn-danger"
                      onClick={() => handleDelete(theorie.id)}
                    >
                      Supprimer
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
};

export default TheorieManager;
