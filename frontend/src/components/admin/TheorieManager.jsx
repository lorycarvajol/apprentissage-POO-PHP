import { useState, useEffect } from 'react';
import { getChapitres, getTheories } from '../../services/contentService';
import { createTheorie, updateTheorie, deleteTheorie } from '../../services/adminService';

const TheorieManager = () => {
  const [theories, setTheories] = useState([]);
  const [chapitres, setChapitres] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [editingTheorie, setEditingTheorie] = useState(null);
  const [formData, setFormData] = useState({
    chapitre_id: '',
    title: '',
    content: '',
    order_index: '',
    estimated_time: ''
  });
  const [message, setMessage] = useState({ type: '', text: '' });

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      setLoading(true);
      const [theoriesResponse, chapitresResponse] = await Promise.all([
        getTheories(),
        getChapitres(false) // Inclure non publiés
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

  const handleOpenModal = (theorie = null) => {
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
    setShowModal(true);
    setMessage({ type: '', text: '' });
  };

  const handleCloseModal = () => {
    setShowModal(false);
    setEditingTheorie(null);
    setFormData({ chapitre_id: '', title: '', content: '', order_index: '', estimated_time: '' });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!formData.chapitre_id) {
      setMessage({ type: 'error', text: 'Veuillez sélectionner un chapitre' });
      return;
    }

    try {
      if (editingTheorie) {
        await updateTheorie(editingTheorie.id, formData);
        setMessage({ type: 'success', text: 'Théorie mise à jour avec succès' });
      } else {
        await createTheorie(formData);
        setMessage({ type: 'success', text: 'Théorie créée avec succès' });
      }

      handleCloseModal();
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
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

  return (
    <div>
      <div className="manager-header">
        <h2>Gestion des Théories</h2>
        <button className="btn btn-primary" onClick={() => handleOpenModal()}>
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
                      onClick={() => handleOpenModal(theorie)}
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

      {showModal && (
        <div className="modal-overlay" onClick={handleCloseModal}>
          <div className="modal" onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3>{editingTheorie ? 'Modifier la théorie' : 'Nouvelle théorie'}</h3>
            </div>

            <form onSubmit={handleSubmit}>
              <div className="modal-body">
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
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Contenu *</label>
                  <textarea
                    className="form-control"
                    style={{ minHeight: '300px' }}
                    value={formData.content}
                    onChange={(e) => setFormData({ ...formData, content: e.target.value })}
                    required
                    placeholder="Saisissez le contenu de la théorie..."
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
                  <label className="form-label">Temps estimé (en minutes)</label>
                  <input
                    type="number"
                    className="form-control"
                    value={formData.estimated_time}
                    onChange={(e) => setFormData({ ...formData, estimated_time: parseInt(e.target.value) })}
                    min="1"
                    placeholder="Ex: 15"
                  />
                </div>
              </div>

              <div className="modal-footer">
                <button type="button" className="btn btn-secondary" onClick={handleCloseModal}>
                  Annuler
                </button>
                <button type="submit" className="btn btn-primary">
                  {editingTheorie ? 'Mettre à jour' : 'Créer'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default TheorieManager;
