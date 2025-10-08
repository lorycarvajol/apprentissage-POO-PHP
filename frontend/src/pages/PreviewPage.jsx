import { useState, useEffect } from 'react';
import '../styles/Content.css';
import '../styles/Preview.css';

const PreviewPage = () => {
  const [content, setContent] = useState('');
  const [title, setTitle] = useState('Aperçu du contenu');

  useEffect(() => {
    // Écouter les messages de la fenêtre parent (admin)
    const handleMessage = (event) => {
      // Sécurité : vérifier l'origine si nécessaire
      // if (event.origin !== window.location.origin) return;

      if (event.data.type === 'PREVIEW_UPDATE') {
        setContent(event.data.content || '');
        if (event.data.title) {
          setTitle(event.data.title);
        }
      }
    };

    window.addEventListener('message', handleMessage);

    // Notifier la fenêtre parent que la preview est prête
    if (window.opener) {
      window.opener.postMessage({ type: 'PREVIEW_READY' }, window.location.origin);
    }

    return () => {
      window.removeEventListener('message', handleMessage);
    };
  }, []);

  return (
    <div className="preview-page">
      <div className="preview-header">
        <h1>🔍 {title}</h1>
        <p className="preview-notice">Cette fenêtre se met à jour automatiquement lors de vos modifications</p>
      </div>

      <div className="theory-container">
        <div className="theory-content" dangerouslySetInnerHTML={{ __html: content }} />
      </div>

      {!content && (
        <div className="preview-empty">
          <p>En attente de contenu...</p>
          <p className="text-muted">Le contenu s'affichera ici au fur et à mesure de votre édition</p>
        </div>
      )}
    </div>
  );
};

export default PreviewPage;
