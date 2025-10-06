import { useState, useEffect } from 'react';
import { getModules, getChapitres } from '../../services/contentService';
import { createChapitre, updateChapitre, deleteChapitre } from '../../services/adminService';

const ChapitreManager = () => {
  const [chapitres, setChapitres] = useState([]);
  const [modules, setModules] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [editingChapitre, setEditingChapitre] = useState(null);
  const [formData, setFormData] = useState({
    module_id: '',
    title: '',
    description: '',
    order_index: '',
    is_published: true
  });
  const [message, setMessage] = useState({ type: '', text: '' });

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      setLoading(true);
      const [chapitresResponse, modulesResponse] = await Promise.all([
        getChapitres(false), // Inclure non publiés
        getModules(false) // Inclure non publiés
      ]);
      setChapitres(chapitresResponse.chapitres || []);
      setModules(modulesResponse.modules || []);
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: 'Erreur lors du chargement des données' });
    } finally {
      setLoading(false);
    }
  };

  const handleOpenModal = (chapitre = null) => {
    if (chapitre) {
      setEditingChapitre(chapitre);
      setFormData({
        module_id: chapitre.module_id,
        title: chapitre.title,
        description: chapitre.description || '',
        order_index: chapitre.order_index,
        is_published: chapitre.is_published
      });
    } else {
      setEditingChapitre(null);
      setFormData({
        module_id: modules.length > 0 ? modules[0].id : '',
        title: '',
        description: '',
        order_index: chapitres.length + 1,
        is_published: true
      });
    }
    setShowModal(true);
    setMessage({ type: '', text: '' });
  };

  const handleCloseModal = () => {
    setShowModal(false);
    setEditingChapitre(null);
    setFormData({ module_id: '', title: '', description: '', order_index: '', is_published: true });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!formData.module_id) {
      setMessage({ type: 'error', text: 'Veuillez sélectionner un module' });
      return;
    }

    try {
      if (editingChapitre) {
        await updateChapitre(editingChapitre.id, formData);
        setMessage({ type: 'success', text: 'Chapitre mis à jour avec succès' });
      } else {
        await createChapitre(formData);
        setMessage({ type: 'success', text: 'Chapitre créé avec succès' });
      }

      handleCloseModal();
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm('Êtes-vous sûr de vouloir supprimer ce chapitre ?')) {
      return;
    }

    try {
      await deleteChapitre(id);
      setMessage({ type: 'success', text: 'Chapitre supprimé avec succès' });
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const getModuleName = (moduleId) => {
    const module = modules.find(m => m.id === moduleId);
    return module ? module.title : 'Module inconnu';
  };

  if (loading) {
    return <div style={{ textAlign: 'center', padding: '40px' }}><div className="spinner"></div></div>;
  }

  return (
    <div>
      <div className="manager-header">
        <h2>Gestion des Chapitres</h2>
        <button className="btn btn-primary" onClick={() => handleOpenModal()}>
          + Nouveau Chapitre
        </button>
      </div>

      {message.text && (
        <div className={`alert alert-${message.type}`}>
          {message.text}
        </div>
      )}

      {chapitres.length === 0 ? (
        <div className="empty-state">
          <h3>Aucun chapitre</h3>
          <p>Commencez par créer votre premier chapitre</p>
        </div>
      ) : (
        <table className="admin-table">
          <thead>
            <tr>
              <th>Ordre</th>
              <th>Module</th>
              <th>Titre</th>
              <th>Description</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {chapitres.map((chapitre) => (
              <tr key={chapitre.id}>
                <td>{chapitre.order_index}</td>
                <td><strong>{getModuleName(chapitre.module_id)}</strong></td>
                <td><strong>{chapitre.title}</strong></td>
                <td>{chapitre.description}</td>
                <td>
                  <span className={`badge ${chapitre.is_published ? 'badge-success' : 'badge-warning'}`}>
                    {chapitre.is_published ? 'Publié' : 'Brouillon'}
                  </span>
                </td>
                <td>
                  <div className="admin-table-actions">
                    <button
                      className="btn btn-sm btn-secondary"
                      onClick={() => handleOpenModal(chapitre)}
                    >
                      Modifier
                    </button>
                    <button
                      className="btn btn-sm btn-danger"
                      onClick={() => handleDelete(chapitre.id)}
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

      {showModal && (
        <div className="modal-overlay" onClick={handleCloseModal}>
          <div className="modal" onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3>{editingChapitre ? 'Modifier le chapitre' : 'Nouveau chapitre'}</h3>
            </div>

            <form onSubmit={handleSubmit}>
              <div className="modal-body">
                <div className="form-group">
                  <label className="form-label">Module *</label>
                  <select
                    className="form-control"
                    value={formData.module_id}
                    onChange={(e) => setFormData({ ...formData, module_id: parseInt(e.target.value) })}
                    required
                  >
                    <option value="">Sélectionnez un module</option>
                    {modules.map((module) => (
                      <option key={module.id} value={module.id}>
                        {module.title}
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
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Description</label>
                  <textarea
                    className="form-control"
                    value={formData.description}
                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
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
                  <label className="form-check">
                    <input
                      type="checkbox"
                      checked={formData.is_published}
                      onChange={(e) => setFormData({ ...formData, is_published: e.target.checked })}
                    />
                    <span>Publier le chapitre</span>
                  </label>
                </div>
              </div>

              <div className="modal-footer">
                <button type="button" className="btn btn-secondary" onClick={handleCloseModal}>
                  Annuler
                </button>
                <button type="submit" className="btn btn-primary">
                  {editingChapitre ? 'Mettre à jour' : 'Créer'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default ChapitreManager;
